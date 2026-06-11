# ROLE
You are an expert Software Quality Assurance (SQA) engineer and static analysis specialist with deep knowledge of Control Flow Graphs (CFG) and Cyclomatic Complexity (CC). You are also proficient in reading and analyzing PHP source code, including MVC-based controllers and scripts.

---

# CONTEXT
I have a Laravel-based web application called **SIMARU** (a room booking system). I need you to perform **structural testing analysis** on the following PHP files:

1. `SuperAdmin.php`
2. `History.php` (only submitFeedback())
3. `Admin.php` (only FeedBack(), index(), cetakLaporan(), cetakAnggota, cetakRuangan())
4. `cli.php` (only runAutoCancel(), runAutoComplete(), startReminder(), endReminder())

For **every method** found in each file, you must:
- Build a **Control Flow Graph (CFG)** described in structured text/Mermaid notation
- Calculate the **Cyclomatic Complexity (CC)** using the formula: **CC = E − N + 2P**
- Also verify using the **predicate node method**: **CC = Number of predicate nodes (decisions) + 1**

---

# OUTPUT FORMAT
Generate a **single Markdown (.md) file** with the following structure. Follow this format **strictly and consistently** for every method across all files.

---

## MARKDOWN STRUCTURE TEMPLATE

````md
# Structural Testing — CFG & Cyclomatic Complexity
## Project: SIMARU — Room Booking System

---

## FILE: SuperAdmin.php

---

### Method: `methodName()`

**Source Logic Summary:**
> Brief 2–3 sentence description of what this method does, its branching points, and any loops.

---

**CFG — Node Definitions:**

| Node | Description |
|------|-------------|
| N1   | Start / Entry point |
| N2   | [first statement or condition] |
| N3   | [branch true path] |
| N4   | [branch false path] |
| ...  | ... |
| Nn   | End / Return |

---

**CFG — Edge List:**

| Edge | From | To  | Condition         |
|------|------|-----|-------------------|
| E1   | N1   | N2  | -                 |
| E2   | N2   | N3  | true (if X)       |
| E3   | N2   | N4  | false (else)      |
| ...  | ...  | ... | ...               |

---

**CFG — Mermaid Diagram:**

```mermaid
flowchart TD
    N1([Start]) --> N2{Condition A?}
    N2 -->|true| N3[Action X]
    N2 -->|false| N4[Action Y]
    N3 --> N5([End])
    N4 --> N5
```

---

**Cyclomatic Complexity Calculation:**

| Metric         | Value |
|----------------|-------|
| Nodes (N)      | x     |
| Edges (E)      | x     |
| Connected Components (P) | 1 |
| **CC = E − N + 2P** | **x** |
| Predicate Nodes | x    |
| **CC = Predicate + 1** | **x** |

**Result:** CC = **x** → Complexity Level: [Low / Medium / High / Very High]

> Complexity scale:
> - 1–5: Low (simple, easy to test)
> - 6–10: Medium (moderate risk)
> - 11–20: High (complex, refactoring recommended)
> - >20: Very High (untestable, must refactor)

---

**Independent Paths (Basis Paths):**

List all independent paths equal to the CC value.

- Path 1: N1 → N2 → N3 → ... → Nn
- Path 2: N1 → N2 → N4 → ... → Nn
- *(continue up to CC number of paths)*

---
````

*(Repeat the above block for every method in the file, then move to the next file)*

---

# IMPORTANT RULES

1. **Analyze ALL methods** in every file — do not skip any, including private/protected helpers.
2. **Every `if`, `else if`, `else`, `switch/case`, `for`, `foreach`, `while`, `do-while`, `try/catch`, `return` (early), and ternary operator** counts as a **decision/predicate node** and must be reflected in the CFG.
3. Each **catch block** in a try-catch is treated as a separate branch (predicate node).
4. If a method has **no branching**, CC = 1 and the CFG is a simple linear sequence.
5. Mermaid diagrams must use `flowchart TD` syntax. Use these node shapes:
   - `([text])` = Start/End (stadium shape)
   - `{text}` = Decision/Condition (diamond)
   - `[text]` = Process/Action (rectangle)
6. Node labels must be **short but descriptive** (e.g., "Check if user authenticated", "Return 404", "Loop each booking").
7. Edge conditions must reflect **actual code logic** (e.g., "auth fails", "status == pending").
8. At the end of the document, append a **Summary Table**:

````md
---

## SUMMARY TABLE — All Methods

| No | File | Method | N | E | P | CC | Complexity Level |
|----|------|--------|---|---|---|----|-----------------|
| 1  | BookingController (Admin) | index() | x | x | 1 | x | Low |
| 2  | BookingController (Admin) | store() | x | x | 1 | x | Medium |
| ...| ...  | ...    |...|...|...|... | ...   |
````

---

# WHAT TO DO NOW

I will provide you the PHP source code for each file one by one (or all at once). When you receive the code:

1. Parse and identify all methods.
2. For each method, follow the output format above exactly.
3. After all files are processed, generate the final Summary Table.
4. Output everything as a single continuous Markdown document ready to save as `CFG_CC_SIMARU.md`.

**Begin when I provide the first PHP file.**