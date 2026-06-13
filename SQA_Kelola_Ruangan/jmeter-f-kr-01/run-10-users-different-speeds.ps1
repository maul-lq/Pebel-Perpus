[CmdletBinding()]
param(
    [Parameter(Mandatory = $true)]
    [string]$JMeterPath,
    [Parameter(Mandatory = $true)]
    [string]$AdminEmail,
    [Parameter(Mandatory = $true)]
    [string]$AdminPassword,
    [string]$Protocol = 'http',
    [string]$HostName = 'localhost',
    [int]$Port = 80,
    [int]$RampUpSeconds = 1,
    [int]$DurationSeconds = 120,
    [string]$Captcha = 'R7SBBM'
)

$ErrorActionPreference = 'Stop'

$jmeter = (Resolve-Path -LiteralPath $JMeterPath).Path
$testDirectory = $PSScriptRoot
$testPlan = Join-Path $testDirectory 'F-KR-01.jmx'
$resultsDirectory = Join-Path $testDirectory 'results'

if (-not (Test-Path -LiteralPath $testPlan)) {
    throw "Test plan tidak ditemukan: $testPlan"
}

New-Item -ItemType Directory -Force -Path $resultsDirectory | Out-Null

# CPS adalah properti per proses JMeter. Setiap proses di bawah menjalankan
# tepat satu virtual user agar kesepuluh user memiliki kecepatan berbeda.
$profiles = @(
    @{ Name = 'user-01-256kbps'; Cps = 32000; Description = '256 Kbps' },
    @{ Name = 'user-02-384kbps'; Cps = 48000; Description = '384 Kbps' },
    @{ Name = 'user-03-512kbps'; Cps = 64000; Description = '512 Kbps' },
    @{ Name = 'user-04-768kbps'; Cps = 96000; Description = '768 Kbps' },
    @{ Name = 'user-05-1mbps'; Cps = 125000; Description = '1 Mbps' },
    @{ Name = 'user-06-1-5mbps'; Cps = 187500; Description = '1.5 Mbps' },
    @{ Name = 'user-07-2mbps'; Cps = 250000; Description = '2 Mbps' },
    @{ Name = 'user-08-3mbps'; Cps = 375000; Description = '3 Mbps' },
    @{ Name = 'user-09-4mbps'; Cps = 500000; Description = '4 Mbps' },
    @{ Name = 'user-10-5mbps'; Cps = 625000; Description = '5 Mbps' }
)

$startedAt = Get-Date
$processes = foreach ($profile in $profiles) {
    $jtl = Join-Path $resultsDirectory "$($profile.Name).jtl"
    $log = Join-Path $resultsDirectory "$($profile.Name).log"
    Remove-Item -LiteralPath $jtl, $log -Force -ErrorAction SilentlyContinue

    $arguments = @(
        '-n',
        '-t', $testPlan,
        "-Jprotocol=$Protocol",
        "-Jhost=$HostName",
        "-Jport=$Port",
        '-Jusers=1',
        "-Jrampup=$RampUpSeconds",
        "-Jduration=$DurationSeconds",
        "-Jprofile=$($profile.Name)",
        "-Jadmin_email=$AdminEmail",
        "-Jadmin_password=$AdminPassword",
        "-Jcaptcha=$Captcha",
        "-Jhttpclient.socket.http.cps=$($profile.Cps)",
        "-Jhttpclient.socket.https.cps=$($profile.Cps)",
        '-l', $jtl,
        '-j', $log
    )

    [pscustomobject]@{
        Profile = $profile
        Process = Start-Process -FilePath $jmeter -ArgumentList $arguments -PassThru -WindowStyle Hidden
        Jtl = $jtl
        Log = $log
    }
}

$processes.Process | Wait-Process
$finishedAt = Get-Date

$summary = foreach ($execution in $processes) {
    $rows = if (Test-Path -LiteralPath $execution.Jtl) {
        @(Import-Csv -LiteralPath $execution.Jtl)
    } else {
        @()
    }

    $transactions = @(
        $rows | Where-Object {
            $_.label -eq 'F-KR-01 - Open Kelola Ruangan' -and $_.responseCode -eq '200'
        }
    )
    $failures = @($rows | Where-Object { $_.success -ne 'true' })
    $logErrors = if (Test-Path -LiteralPath $execution.Log) {
        @(Select-String -LiteralPath $execution.Log -Pattern ' ERROR ')
    } else {
        @('Log JMeter tidak ditemukan')
    }

    [pscustomobject]@{
        UserProfile = $execution.Profile.Name
        SimulatedSpeed = $execution.Profile.Description
        CPS = $execution.Profile.Cps
        SuccessfulTransactions = $transactions.Count
        FailedSamples = $failures.Count
        JMeterLogErrors = $logErrors.Count
        Status = if ($transactions.Count -gt 0 -and $failures.Count -eq 0 -and $logErrors.Count -eq 0) {
            'PASS'
        } else {
            'FAIL'
        }
    }
}

$summaryPath = Join-Path $resultsDirectory 'summary-10-users.csv'
$summary | Export-Csv -LiteralPath $summaryPath -NoTypeInformation -Encoding UTF8
$summary | Format-Table -AutoSize

Write-Host ''
Write-Host "Mulai     : $startedAt"
Write-Host "Selesai   : $finishedAt"
Write-Host "Total user: $($profiles.Count)"
Write-Host "Ringkasan : $summaryPath"

if (@($summary | Where-Object { $_.Status -ne 'PASS' }).Count -gt 0) {
    throw 'Satu atau lebih profil pengujian gagal. Periksa summary dan log per profil.'
}
