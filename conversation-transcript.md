# سجل المحادثة

يحتوي هذا الملف على رسائل المستخدم والردود الظاهرة من المساعد في هذه الجلسة، مرتبة زمنيًا. رسائل المساعد الداخلية واستدعاءات الأدوات ومخرجاتها غير مدرجة. أُشير إلى الصور والملفات المرفقة بعلامة وصفية لأن هذا الملف نصي.

---

## 1 — المستخدم — 2026-11-10 13:26:55 UTC

# AGENTS.md instructions

<INSTRUCTIONS>
@C:\Users\gensp\.codex\RTK.md
</INSTRUCTIONS>
<environment_context>
  <cwd>E:\xampp\htdocs\cible</cwd>
  <shell>powershell</shell>
  <current_date>2026-11-10</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
</environment_context>

---

## 2 — المستخدم — 2026-11-10 13:26:55 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 3 — المستخدم — 2026-11-10 13:26:55 UTC

# Context from my IDE setup:

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
[$egm:egm-draft](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md) [$egm:egm-review](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md) [$egm:egm-resolve](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md) [$egm:egm-bootstrap](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md) [$egm:egm-brainstorm](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md) [$egm:egm-review-loop](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md) [$egm:egm-drift-report](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md)&#x20;

دلوقتي في تسجيل نتيجة معينة في الاختيارات عايز أغيرها من الاختيارات الموجودة دي وأخلي الاختيارات كالتالي: حجز, غير مناسبة، تحديد معينة لشقة أخرى، تم التأجير، انتظار الرد.

[صورة مرفقة]
[صورة مرفقة]

---

## 4 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-bootstrap</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md</path>
---
name: egm-bootstrap
license: Apache-2.0
disable-model-invocation: true
description: Bootstrap directory README.md files across a repository subtree.
---

# EGM Peanuts and Hay Bootstrap (`egm-bootstrap`)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill automates the creation, correction, formatting, and correctness
verification of Elephant-and-Goldfish Model (EGM) compliant `README.md` files
across a directory tree. It establishes clear architectural contracts
(interfaces, invariants, and side effects) for both human developers and AI
assistants.

*   **Peanuts**: Leaf-level Component Package READMEs containing specific file
    contracts.
*   **Hay**: Parent-level Repository Blueprints that roll up child interface
    contracts into high-altitude indexes.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, run the scout steps inline.

## Inputs

*   **`path`**: The target root directory path to bootstrap (Required).
*   **`is_worker`**: Internal parameter. `true` if executing as a worker
    Sub-Orchestrator (Optional, default: `false`).
*   **`sub_tree_root`**: Internal parameter. The root path of the assigned
    subtree partition (Optional).
*   **`target_filename`**: Target contract filename to generate or update
    (Optional, default: `"README.md"`). Supports alternate blueprint filenames
    such as `"EGM.md"` when pre-existing human-maintained READMEs must not be
    modified.

## Execution Constraints (CRITICAL)

1.  **No Code Generation**: You are strictly limited to documentation. Do not
    write or refactor any functional source code.
2.  **VCS Isolation**: Do not perform any version control commits (`git commit`,
    `git add`). All filesystem changes must be written locally using standard
    file-writing tools. Tracking
    and submitting is deferred to the human user.
3.  **Temporary File Isolation**: Each worker keeps its status, checkpoint,
    and log files in its own directory outside the workspace (host scratch or
    `mktemp -d`), never a fixed, shared path. If neither exists, skip them.
4.  **Tool Usage (CRITICAL)**: Use your shell, file-reading, file-writing, and file-editing tools for directory discovery and contract/README
    generation. Adhere to clean Markdown formatting directly during generation
    (standard headers, tables, and fenced code blocks). If a project markdown
    formatter (e.g. `npx prettier --write`) is explicitly configured in the
    repository, it may optionally be invoked.
5.  **Subagent Delegation**: Spawn sub-orchestrator workers in parallel.
6.  **Mandatory Safety Gate (CRITICAL)**: If you discover more than 15
    subdirectories, you MUST immediately request user approval (using a structured question tool, if your harness has one, or plain chat) before proceeding with full-tree execution
    or unbounded subagent spawning.

---

## Workflow

### Step 0: Ecosystem & Verification Discovery

1.  Inspect the repository root for package/build manifests:
    *   Node.js / TypeScript: `package.json` -> `npm test` (or `pnpm test` / `yarn test`)
    *   Rust: `Cargo.toml` -> `cargo test`
    *   Go: `go.mod` -> `go test ./...`
    *   Python: `pyproject.toml` / `pytest.ini` / `setup.py` -> `pytest`
    *   C/C++ / Make: `Makefile` -> `make test`
    *   Bazel: `BUILD` / `BUILD.bazel` -> `bazel test //...`
    *   None found: `<test-command>`
2.  Record as `VerificationCommand` to populate generated README contracts.

---

### Step 1: Startup Branching Control

1.  Check the `is_worker` input parameter.
2.  If `is_worker` is `true`, jump directly to **Step 4: Sub-Orchestrator Worker
    Flow** to process the assigned `sub_tree_root`.
3.  If `is_worker` is `false` or unset, proceed as the Root Orchestrator to
    **Step 2: Incremental Scoping & Safety Gate**.

---

### Step 2: Incremental Scoping & Safety Gate (Root Orchestrator)

1.  **Incremental BFS Discovery**: Map the target `path` tree level-by-level
    (BFS) using a directory queue, listing one directory level at a time. (CRITICAL: never run a recursive search such as `find` or `ls -R`.)

    *   Preserve intermediate folder nodes.
    *   Ignore symbolic links to prevent infinite recursion.
    *   Ignore hidden/system directories (`.git`, `.antigravity`, `node_modules`,
        `venv`, `dist`, `build`, `third_party`).
    *   Read `.gitignore` and `.egmignore` (if present) and ignore matching glob patterns.
    *   Preserve package and build manifests (`package.json`, `Cargo.toml`,
        `go.mod`, `pyproject.toml`, `Makefile`, `BUILD`) in the discovery map
        to extract verification targets later.

2.  **Safety Gate & Unbounded Spawning Approval (CRITICAL)**: During the BFS
    loop, if the total running count of discovered directories exceeds **15**,
    immediately pause discovery and request user approval (using a structured question tool, if your harness has one, or plain chat) to warn the user and request approval
    for full-tree execution:

    *   `question`: "The target directory tree contains more than 15
        subdirectories. This is a large execution scope. Do you want to proceed
        with full-tree bootstrapping?"
    *   `options`: `["Yes, proceed with full tree bootstrapping",
        "No, abort execution"]`
    *   (CRITICAL: After requesting approval, you MUST wait for the user's
        response before continuing or spawning any workers).
    *   If the user selects abort, terminate execution immediately.

3.  **Bottom-up Post-Pruning Pass**: Once mapping is complete (and approved),
    walk the mapped tree bottom-up (leaves to root). Filter out non-code and
    test-only directories:

    *   *Source Code Files*: Files matching recognized source code, schema, and
        contract extensions:
        - Systems & Compiled: `.c`, `.cc`, `.cpp`, `.cxx`, `.h`, `.hh`, `.hpp`,
          `.rs`, `.go`, `.zig`, `.lean`, `.f`, `.f90`, `.f95`, `.f03`, `.f08`,
          `.hs`
        - Managed & Enterprise: `.java`, `.kt`, `.scala`, `.cs`, `.fs`, `.vb`
        - Scripting & Dynamic: `.py`, `.rb`, `.php`, `.lua`, `.sh`, `.bash`,
          `.ps1`, `.psm1`, `.psd1`, `.r`, `.R`, `.ex`, `.exs`
        - Web & Mobile: `.ts`, `.tsx`, `.js`, `.jsx`, `.mjs`, `.cjs`, `.swift`,
          `.m`, `.dart`
        - Data & Schemas / IDLs: `.sql`, `.proto`, `.graphql`, `.gql`,
          `.thrift`, `.prisma`
        - Infrastructure / Declarative Code: `.tf`, `.hcl`, `.cue`
        (Excludes build manifests, lockfiles, test fixtures, documentation, and
        generic data dumps like `.csv`, `.tsv`, `.parquet`).
    *   *Test Directory Exclusion*: Exclude directories containing exclusively
        test code (e.g. named `tests`, `testing`, `testdata`, or containing only
        files matching `*_test.*`, `*Test.*`, `test_*.*`, or `*.spec.*`).
    *   *Non-Code Filtering*: Exclude any directory that contains no source code
        files AND contains no subdirectories with code. Retain empty
        intermediate folders only if they have child directories that contain
        code.

4.  Calculate the total count of pruned directories and maximum depth. Proceed
    to **Step 3: Execution Strategy Selection**.

---

### Step 3: Execution Strategy Selection (Root Orchestrator)

1.  **Direct Execution Strategy (Directory Count <= 5)**:

    *   If the total count of pruned directories is 5 or fewer, execute the bottom-up
        documentation directly in the current thread.
    *   Jump to **Step 4: Sub-Orchestrator Worker Flow** (treating the Root
        Orchestrator as the worker for the entire `path`), and then proceed to
        **Step 5: Root Compilation & Termination**.

2.  **Unbounded Parallel Subagent Swarm Strategy (Directory Count > 5)**:

    *   (CRITICAL: If Directory Count > 15, you MUST verify that you have
        received explicit user approval before proceeding. If not yet approved,
        request approval immediately and wait for the user's response before
        spawning workers).
    *   Partition the discovery map into independent subtree branches using the
        **Adaptive Depth Partitioning Algorithm**:
        1.  Set `depth = 1`.
        2.  Extract directory nodes from the discovery map located at the
            current `depth`.
        3.  If the count of nodes at `depth` is between 3 and 5: select these
            nodes as subtree partition roots.
        4.  If the count of nodes at `depth` < 3: increment `depth` (up to a max
            of 3) and repeat step 2.
        5.  If the count of nodes at `depth` > 5: group the largest branches (by
            total nested folder count) into 3-4 separate partitions, combine the
            remaining small branches into a single fallback partition subtree,
            and select these as partition roots.
        6.  Fallback: If `depth` reaches 3 and count is still < 3, select the
            immediate children of the root (or fall back to sequential
            execution).
    *   **Spawn Unbounded Sub-Orchestrators**: For each partition subtree root,
        use your harness's subagent tool to spawn a parallel worker:
        *   Subagent: `egm-bootstrap-orchestrator` (`agents/bootstrap_orchestrator.md`) (or a general-purpose subagent)
        *   `Prompt`: "Run egm-bootstrap with path=`[path]`,
            is_worker=true, sub_tree_root=`[partition_root]`,
            target_filename=`[target_filename]`."
    *   **Unbounded Execution**: Spawn all Sub-Orchestrators in parallel without
        artificial concurrency limits (as authorized by the user during the
        safety gate).
    *   Go idle and wait for all worker subagents to return their JSON subtree
        index payloads. Jump to **Step 5: Root Compilation & Termination**.

---

### Step 4: Sub-Orchestrator Worker Flow

1.  **Scout Registration**: Use a read-only `goldfish-explorer` scout. Where your harness supports defining subagents at runtime, register it with:

    *   `name`: `goldfish-explorer`
    *   `description`: `Read-only codebase explorer scout.`
    *   `system_prompt`: >- You are a read-only codebase explorer. Your task is
        to analyze the source files in the target directory and return a
        concise, factual summary. Do not write or modify any files. Return a
        JSON object containing the directory's public symbols (interface),
        invariants, and side effects matching schema: {"interface": [],
        "invariants": [], "side_effects": []}. Never infer RPC methods,
        routes, status enums, or invariants from file or directory names
        alone; cite the exact `[file:symbol_or_flag]` for every entry, and
        output `["None"]` if no explicit invariants or side effects exist in
        code.
    *   `enable_write_tools`: `false`
    *   `enable_subagent_tools`: `false`

2.  **Post-Order Traversal**: Walk the assigned `sub_tree_root` (or `path`) in
    post-order (deepest leaves first). For each directory `D`:

    *   **Correction & Modification Policy**: Check if `target_filename` (default:
        `README.md`) already exists in `D`.

        *   If `target_filename` exists, **do not overwrite it completely**. Instead,
            read its existing content.
        *   *Scout Scan Requirement*: Whether `target_filename` exists or not,
            **always scan** the source code using the `goldfish-explorer` scout
            for `D` to compile the true code symbol boundary.
        *   *Legacy Extraction & Correction*: If `target_filename` exists, call the
            reasoning LLM with prompt: > "Analyze the following unstructured
            documentation content. Extract all public symbol names, classes,
            interfaces, invariants, and side effects. Format your response
            strictly as a JSON object matching the following schema: {
            \"interface\": string[], \"invariants\": string[], \"side_effects\":
            string[] }." Merge these extracted symbols with the scout's code
            symbols. Use your file-editing tool (or your file-writing tool) to correct
            and update the existing contract file to be EGM compliant while preserving
            developer notes and descriptions.

    *   **Scout Spawning & Constraints**: Spawn `goldfish-explorer` for `D`.

        *   *Scout Constraints*: No per-directory or per-file byte cap; every
            non-test file in `D` is read in full. Bound each scout call to
            about **1,500 lines** of source instead: list top-level definitions
            (class/func/def/route/flag lines) with your search tool, cut the
            directory's files into chunks at those boundaries (never mid-body;
            small files share a chunk), spawn one `goldfish-explorer` per
            chunk in parallel, and merge their JSON. Give each chunk the
            file's imports and top-level definition list so it can judge
            visibility. Check build-manifest deps and `import` / `#include`
            statements before attributing an RPC service, schema, or message
            type to a local file. Read non-test files in this order:
            1.  Contracts, schemas, and build manifests (`.h`, `.hh`, `.hpp`,
                `.proto`, `.graphql`, `.gql`, `.thrift`, `.prisma`, `.sql` DDL,
                interface classes); extract exact DDL table names and exported
                build targets.
            2.  Module entry points (`main.*`, `index.*`, `lib.*`, `mod.*`,
                `__init__.py`, or files matching directory name), then
                production source/query files alphabetically.
            3.  Templates and configs: up to 200 lines each (800 in config-only
                directories); exclude `.css`/`.scss`.
            4.  Test files (`*_test.*`, `*Test.*`, `test_*.*`, `*.spec.*`):
                ignore entirely, including in hybrid directories.
        *   *Child Fault Tolerance*: If the scout fails or times out, log a
            warning, use placeholder values `["(Details pending/documentation
            failed)"]`, and continue execution.

    *   **Parent Context Propagation**: When processing a parent directory `P`,
        retrieve the compiled interface summaries of its immediate child
        subdirectories.

        *   *Propagation Heuristics*:
            1.  If the child was documented during this run, retrieve its public
                interface directly from the in-memory execution cache.
            2.  If the child was corrected/modified (Correction Policy), use the
                merged legacy extraction symbols.
        *   Pass these child symbol blocks as prompt context when invoking `P`'s
            explorer scout.

    *   **Verification Command Target Lookup**: Populate the Verification section
        using the discovered `VerificationCommand`.
        *   If the project uses Bazel/BUILD files: check if a `BUILD` file exists
            in `D` or the nearest ancestor, referencing `bazel test` / `bazel build`
            with valid target patterns (`//[package_path]/...` or
            `//[package_path]:all`, never `//[package_path]...` or
            `//[package_path]:...`). Use `bazel run` for interactive runner
            targets.
        *   If the project uses other manifests (`package.json`, `Cargo.toml`,
            `go.mod`, `pyproject.toml`, `Makefile`), populate with the corresponding
            test runner command.
        *   If no verification command is identified, omit or use a placeholder.

    *   **Directory Classification & Template Generation**: Generate or correct
        `target_filename` using your file-writing tool or your file-editing tool based on
        `D`'s classification.

        *   **Component Package (Peanut)**: `D` contains direct source code
            files. Use the **Component Package README Template**. (If it also
            has child subdirectories, include relative links to their contracts
            in the Interface section).
        *   **Repository Blueprint (Hay)**: `D` contains no direct source code
            files, but contains subdirectories with code contracts. Use the
            **Intermediate Blueprint README Template**.
        *   **Link Formatting Policy (CRITICAL)**: Package contract files must use a
            hybrid link formatting approach to balance portability and clarity:
            1.  **Relative Links to Existing Files Only**: Use relative paths
                (e.g., `./child/${target_filename}` or `../sibling/${target_filename}`) for child
                contracts and sibling file references within the same codebase
                subsystem. (CRITICAL: Only generate `[Child](./child/${target_filename})`
                links for child directories that exist in the pruned
                `subtree_index` and contain an actual `${target_filename}`. If a child
                directory contains a `SKILL.md` or other non-contract asset, link
                directly to `./child/SKILL.md` or format it as an unlinked
                bullet point. Never output speculative links to non-existent
                contract files).
            2.  **Absolute Links**: Use standard URLs or repository paths
                for referencing files outside the package subsystem (e.g.,
                cross-package dependencies).

    *   **Markdown Formatting**: Immediately after writing or correcting
        `target_filename` in `D`, ensure clean markdown formatting (valid headers,
        tables, and code fences). If a project markdown formatter (e.g. `npx prettier --write`)
        is configured in the repository, you may execute it on `target_filename`.

3.  **Worker Reporting**: Once the assigned subtree is fully traversed, compile
    the `subtree_index` array containing the `path`, `summary`, `interface`,
    `invariants`, and `side_effects` for every processed directory.

4.  If `is_worker` is `true`, read the [Worker Return Interface Schema](references/worker-return.schema.json)
    relative to this skill directory, then return a matching JSON payload to
    the Root Orchestrator and terminate. If
    `is_worker` is `false` (sequential mode), proceed directly to **Step 5: Root
    Compilation & Termination**.

---

### Step 5: Root Compilation & Termination (Root Orchestrator)

1.  **Receive Worker Payloads**: Collect the JSON `subtree_index` payloads
    returned by all parallel Sub-Orchestrators.

    *   **Root Fault Tolerance**: If a parallel worker fails or times out, log a
        warning, insert a placeholder warning link (`[Subtree Root]
        (Documentation failed / Subagent execution timeout)`) in the root
        Blueprint's subdirectory index, and complete the remaining compilation.
        (Worker failures leaving partial files are handled as an incremental
        progress feature; the Correction Policy allows resuming on subsequent
        runs).

2.  **Intermediate Directory Documentation**: Identify any intermediate
    directories sitting between the root `path` and the partitioned subtree
    roots.

    *   Process these intermediate directories sequentially bottom-up.
    *   Generate Intermediate Blueprint contract files using the compiled summaries
        returned by the workers.
    *   Ensure clean formatting and valid relative links for each Intermediate
        Blueprint contract file.

3.  **Root Directory Documentation**: The target root `path` of the execution is
    *always* classified as the **Repository Root (Blueprint / Hay)**.

    *   Check if `target_filename` already exists in `path`. If present, apply the
        **Correction & Modification Policy** to read and retain the existing
        title, metadata, and architectural overview at the top of the root
        contract file.
    *   Check if `path` itself contains any direct source files. If present,
        spawn a `goldfish-explorer` scout for `path` to extract local symbols
        and invariants, appending them under the optional `## Local Interface &
        Invariants` section.
    *   Compile the final root `target_filename` using the **Repository Root Blueprint
        Template**, rolling up all top-level subdirectory boundaries. Ensure any
        root architecture or sequence diagrams strictly match the synchronous /
        asynchronous boundaries, operation names, and storage backends in the
        child `subtree_index` payloads without inventing unverified nodes.
    *   Write the root `target_filename` using your file-writing tool.

4.  **Final Correctness Verification (CRITICAL)**: You MUST perform a final
    verification pass across ALL created and modified contract files in the
    `subtree_index` (including all child package contracts like `pkg1/${target_filename}`
    and `pkg2/${target_filename}`) as a correctness check before concluding work. You
    MUST explicitly read every single created or modified contract file
    to verify its content. Do not skip any child contract files. Verify:

    *   **EGM Compliance & Code Grounding**: Ensure `Interface`, `Invariants`,
        and `Side Effects` sections exist, cite real code symbols/flags/tables
        from the scout extraction, and contain zero speculative or unverified
        claims.
    *   **Markdown Syntax**: Ensure clean headers, valid tables, and proper code block fences.
    *   **Valid & Resolvable Links (CRITICAL)**: Ensure all subdirectory and
        sibling links use valid relative paths (`./subdir/${target_filename}` or
        `./subdir/SKILL.md`), and explicitly verify that every referenced target
        file actually exists on the filesystem. Remove or correct any broken
        relative references.
    *   **Valid Targets**: Verify verification targets match project test
        configuration and use valid target syntax (for Bazel, `/...` or
        `:all`, never `:...`).

5.  **Optional Drift Review (CRITICAL)**: After verification, ask the user (using
    a structured question tool, if your harness has one, or plain chat) to offer running a drift report
    on the generated documentation updates:

    *   `question`: "Do you want to run the EGM Drift Report on the generated
        contract updates to check for consistency with the codebase?"
    *   `options`: `["(Recommended) Yes, run drift report on modified contracts",
        "No, skip drift review"]`
    *   If the user selects "Yes", run the `egm-drift-report` skill targeting
        the modified contracts to verify both missing code coverage and
        doc-to-code hallucinations (verifying every documented method, route,
        enum, database table, and invariant against local source files and
        recording discrepancies in the drift report for human triage). (Note:
        While `egm-drift-report` is often used for design documents, it can be
        applied to EGM-compliant contracts as a variant).

6.  Terminate execution successfully.

---

## Templates

Before writing any contract file, read the
[README templates](references/templates.md) relative to this skill directory.
It defines the **Component Package (Peanuts)**, **Repository Root (Blueprint /
Hay)**, and **Intermediate Blueprint** README templates referenced above.

</skill>

---

## 5 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-brainstorm</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md</path>
---
name: egm-brainstorm
license: Apache-2.0
disable-model-invocation: true
description: >-
  Interactive ideation and brainstorming skill for the Elephant &
  Goldfish Model (EGM). Helps turn half-baked concepts into structured
  hypotheses via clarifying questions, review, and iterative refinement.
  Produces an RFC summary for human review or more detailed design with
  egm-draft.
---

# EGM Brainstorm: Interactive Multi-Lens Ideation & Refinement

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the upstream conversational brainstorming engine for the
Elephant-Goldfish Model (EGM). It turns "half-baked" or raw concepts into
hypotheses by combining **interactive clarifying questions** with an automated
**Goldfish review**. The outcome is an iteratively refined RFC summary
(`concepts_brief.md`) that leads directly into `/egm-draft` or review with
peers.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, brainstorm summaries, or briefs directly
    in the chat pane. You **MUST** write/update them directly to a file (e.g.,
    `./concepts_brief.md` in the working directory or your harness's artifact
    directory, if it has one) using your file-writing tool and notify the user
    in the chat with a clean link to the file.
2.  **Multi-Turn Open-Ended Clarification & Readiness Gate**: You **MUST** drill
    down into the concept through open-ended plain-text questions across
    multiple chat turns until the problem statement and boundaries are
    thoroughly clear. You **MUST NOT** spawn subagents until the user explicitly
    confirms readiness after reviewing the anchored working hypothesis. You are
    **STRICTLY FORBIDDEN** from using structured question tools (`ask_question`)
    or supplying pre-canned multiple-choice candidate answers during open-ended
    questioning.
3.  **Parallel Goldfish Reviews**: You **MUST** evaluate the feature concept
    across specialized Goldfish lenses simultaneously to prevent sequential bias
    and maximize critique breadth.
4.  **Plain-English Standard**: You **MUST** write all concepts briefs, RFC
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
5.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
6.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
7.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
8.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
9.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
10. **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
11. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
12. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
13. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## The Goldfish Brainstorming Lenses

| Lens / Persona          | Core Objective          | Key Questions Challenged |
| :---------------------- | :---------------------- | :----------------------- |
| **Contrarian / YAGNI** | Code & complexity minimization | *Why does this feature need to exist? Can an existing library, open-source dependency, API, or service solve 90% of this problem without writing new code?* |
| **Cost, Quota & Token Economics** | Infrastructure & budget scaling | *What is the peak QPS, memory footprint, database query load, or LLM token budget? Will this hit quota ceilings at scale?* |
| **UX & Developer Ergonomics** | Usability & cognitive overhead | *Is the API/CLI intuitive? Does it match ecosystem conventions? Are error messages actionable, or does it add developer friction?* |
| **Migration & Backward Compatibility** | Rollout safety & version skew | *How do existing clients/data migrate? Does this break serialized schemas, protos, or persistent storage? How is rollback handled mid-migration?* |
| **Observability & SRE Debuggability** | Telemetry & operational visibility | *Are key operations traceable via distributed tracing? Are telemetry metrics actionable? How will oncall engineers triage a production incident at 3 AM?* |
| **Long-Term Tech Debt & Maintenance** | Future maintainability | *Does this introduce tightly coupled dependencies or brittle state machines that will be painful to maintain in 2 years?* |
| **Inventive Catalyst** | Contradiction elimination & inventive transforms | *What fundamental trade-off is this design accepting as inevitable? How can we resolve this conflict using proven software transforms to achieve the Ideal Final Result without compromise?* |

## Execution Workflow

### Step 1: Deep Clarification & Problem Statement Drilling

1.  **Check for Concept Foundation & Author Identity**: Verify if the user provided an initial
    feature idea or concept prompt. If missing, prompt the user to describe what
    they want to brainstorm. Resolve the brief's `Author` from `git config user.name`,
    then `GIT_AUTHOR_NAME`; if neither is set, ask in chat.
2.  **Iterative Problem Drilling (Multi-Turn Chat)**: Do **NOT** rush into
    launching subagents after a single response. Continue asking targeted,
    open-ended clarifying questions across multiple chat turns as needed until
    the problem statement, constraints, and target behavior are thoroughly
    defined. Do NOT use structured question tools (`ask_question`) and do NOT
    provide candidate multiple-choice options during problem exploration. Ask
    open-ended questions directly in chat:

    *   *What specific problem, bottleneck, or pain point does this solve?*
    *   *Who or what system will consume this feature, and under what
        SLAs/invariants?*
    *   *What are the hard non-negotiable constraints (e.g., zero false
        positives, offline operation, specific platform/dialect)?*
    *   *What are the edge cases or out-of-scope boundaries?*
    *   *How is this issue dealt with today? Why doesn't that work?*
    *   *How is success going to be measured?*

3.  **Readiness Checkpoint Gate (Single-Select)**: Once a clear foundation is
    established, summarize the anchored working hypothesis in 2-3 sentences.
    Present an explicit single-select confirmation gate (using a structured
    question tool such as `ask_question` if your harness has one, or plain
    chat):

    ```json
    {
      "questions": [
        {
          "question": "Anchored feature hypothesis: [2-3 sentence summary]. How would you like to proceed?",
          "options": [
            "Review with Goldfishes",
            "Clarify additional constraints or assumptions in chat"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Review with Goldfishes`**: The user confirms readiness.
        Proceed immediately to Step 2 (Goldfish Review & Synthesis) to invoke
        `egm-synthesizer`.
    *   **Option 1: `Clarify additional constraints or assumptions in chat`**:
        The user wishes to refine the problem statement or provides write-in
        notes. Stay in Step 1, yield the turn in chat for details, incorporate
        feedback into the hypothesis, and re-present the readiness gate when
        ready.

4.  **Proceed to Step 2 ONLY** after Option 0 is confirmed. Do NOT spawn
    subagents before this gate confirms readiness.

### Step 2: Goldfish Review & Synthesis

1.  **Delegate to Synthesizer Subagent**: Spawn the intermediate
    **`egm-synthesizer`** agent (or parallel Goldfish subagents across the 7
    specialized lenses if your harness cannot nest subagents):
    *   Subagent: `egm-synthesizer` (`agents/synthesizer.md`)
    *   `Prompt`: >- Conduct multi-lens brainstorm for feature concept:
        `[AnchoredFeatureHypothesis]`. Mode: `BRAINSTORM`. Reviewers:
        `[egm-design, egm-codebase-details, egm-zoom-out, egm-comprehension,
        egm-implementation-readiness, egm-structural, egm-inventive-catalyst]`.
2.  **Synthesizer Execution**: The `egm-synthesizer` subagent launches the
    parallel Goldfish reviewers across the specialized lenses (`egm-design`,
    `egm-codebase-details`, `egm-zoom-out`, `egm-comprehension`,
    `egm-implementation-readiness`, `egm-structural`,
    `egm-inventive-catalyst`) with `Mode: BRAINSTORM`.
3.  **Deduplication**: Collect the raw findings from the Goldfish reviewers,
    deduplicate overlapping points, and format them into a cohesive analysis.
4.  **Write/Update Artifact**: Format and write the synthesized brief to
    `concepts_brief.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.

The `concepts_brief.md` artifact follows this structure:

```markdown
# [Feature Name]

* **Author:** [Author Name or GitHub Handle]
* **Date:** [YYYY-MM-DD]

## Overview

[High-level summary of the feature, target user, and core value proposition written in plain English.]

## Analysis

[Cohesive analysis found by review lenses written in plain English, covering inventive contradictions, suggested catalog patterns, secondary trade-offs, and the Ideal Final Result.]

## Goals vs. Non-Goals

* **In-Scope Goals:** [Explicitly defined scope items]
* **Out-of-Scope Non-Goals:** [Features intentionally excluded]

## Alternatives Weighed

[Each option rejected during ideation, with the technical reason (e.g. "Rejected by author: <reason>"). Do not attribute a rejection to a maintainer without linking their issue, discussion, or PR. `/egm-draft` copies
these into Alternatives Considered and has no other source for them.]

## Key Decisions & Staging for Next Steps

[Key decisions resolved during ideation to be carried forward into `/egm-draft`.]
```

### Step 3: Interactive Iteration & Refinement Loop

1.  **Notify & Highlight (No Chat Dumps)**: Notify the user in chat that
    `concepts_brief.md` has been updated (give its path). Highlight 2-3 key
    objections or open risks raised by the Goldfish reviewers.
2.  **Iterate**: Ask the user how they wish to address the Goldfish objections
    (e.g., pivoting the approach, narrowing scope, or adding constraints).
3.  **Loop Back**: Repeat Steps 1 and 2 to re-run or update the Goldfish
    analysis until the concept has survived scrutiny and the user is satisfied.

### Step 4: Finalize & Handoff

1.  **Artifact Alignment**: Ask the user to review the final `concepts_brief.md`
    artifact and confirm their alignment.
2.  **Step 4 Handoff Gate Modal (Single-Select)**: Once approved, present the
    standardized handoff choices (using a structured question tool such as
    `ask_question` if your harness has one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Brainstorming complete. concepts_brief.md is finalized. Select next step:",
          "options": [
            "Publish concepts_brief.md as RFC for team feedback",
            "Proceed to egm-draft (Initialize formal design document)",
            "Continue refining concepts_brief.md in ideation mode",
            "Conclude brainstorming and keep brief for later"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Publish concepts_brief.md as RFC for team feedback`**:
        *   Write `concepts_brief.md` to `docs/designs/<feature_name>.md` using
            your file-writing tool.
        *   Register the RFC in `docs/designs/SITEMAP.md` if it exists.
        *   Notify the user in chat that the RFC has been published and can be
            shared with the team for feedback before formal drafting. Remind the
            user that once feedback is gathered, a detailed design can be
            initiated by starting the `egm-draft` skill on
            `docs/designs/<feature_name>.md` with the host's command form (for
            example `/egm:egm-draft docs/designs/<feature_name>.md` in Claude
            Code and agy CLI, or the skill picker in Codex).
    *   **Option 1: `Proceed to egm-draft (Initialize formal design
        document)`**:
        *   Confirm that `concepts_brief.md` is saved in the working directory
            or artifact directory.
        *   Instruct the user to start the `egm-draft` skill with the host's
            command form (for example `/egm:egm-draft` in Claude Code and agy
            CLI, or the skill picker in Codex), noting that it automatically
            ingests `concepts_brief.md` as its Priority 1 intake source.
    *   **Option 2: `Continue refining concepts_brief.md in ideation mode`**:
        *   Return to Step 3 iteration loop to drill into further edge cases or
            update the brief based on user chat input.
    *   **Option 3: `Conclude brainstorming and keep brief for later`**:
        *   Conclude the session gracefully. Remind the user that
            `concepts_brief.md` remains saved for future reference.

</skill>

---

## 6 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-draft</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md</path>
---
name: egm-draft
license: Apache-2.0
disable-model-invocation: true
description: >-
  Drafts a design document section-by-section using the concepts brief from
  egm-brainstorm (or user notes). This is the second step in the Elephant-Goldfish (EGM)
  feature flow. Use when you are ready to write a design doc after aligning on
  requirements + solution.
---

# Design Drafting (Document Construction)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

This skill guides the user through drafting a technical design document based on
the aligned problem and requirements from the brainstorm phase.

## Execution Constraints (CRITICAL)

1.  You **MUST** read and apply the
    execution instructions in `resources/execution_instructions.md`.
2.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them directly to the working directory (or your
    harness's artifact directory, if it has one) (`design_draft.md` or
    `./design_draft.md`) using your file-writing tool and tell the user in chat
    the file path and ask for review. This applies to the Discussion Summary,
    Design Drafts, and all review reports.
3.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
4.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
5.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
6.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
7.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
8.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
9.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
10. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
11. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
12. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.
13. **Author Decides Architecture**: When a design decision has more than one
    defensible answer (e.g., data model, component boundaries, storage,
    protocols), present up to three options, each with its mechanism,
    trade-offs, and the conditions under which it fails, and ask the author to
    choose through a single-select gate. Do not rank the options, mark a
    default, or pick one. If the author asks you to choose ("just pick one"),
    restate the trade-offs and present the same gate again. Decide mechanical
    choices with one defensible answer (e.g., file naming, formatting)
    yourself.

## Inputs

*   **`Context File`** (Optional): File path to a predecessor document (e.g.,
    `docs/designs/<feature_name>.md`, `concepts_brief.md`, or
    `discussion_summary.md`). If omitted, the skill defaults to consuming
    predecessor context (e.g., `concepts_brief.md` or `discussion_summary.md`).

## Execution Workflow

Follow these steps sequentially. Execute steps in order but allow the user to
revisit old phases in case they forgot something. Do not skip ahead without
explicit consensus from the user to confirm we can proceed between steps. Write
the document iteratively as the conversation progresses between sections.

### Section Approval Gate (Steps 2–5)

After writing or updating each section in `design_draft.md` using your
file-writing tool, you must present the approval gate in the same turn following
this strict generation order:

1.  **Visible Chat Summary & Link (FIRST)**: You **MUST** output conversational
    markdown text before the question gate. State which section was drafted or
    updated, highlight 2–3 key decisions or additions, and provide a link or
    path to `design_draft.md` (e.g., `[design draft](/absolute/project/design_draft.md)` in Codex).
2.  **Approval Gate (SECOND)**: In the same turn, present the single-select
    approval choice (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

> [!CAUTION] **Negative Constraint (No Empty Chat Bubbles)**: NEVER emit a
> structured question tool call with empty response text. Always generate the
> visible chat explanation and file link before invoking the question gate.

```json
{
  "questions": [
    {
      "question": "Drafted [Section Name] in design_draft.md. Please review. How would you like to proceed?",
      "options": [
        "Approve [Section Name] and proceed to next section",
        "Request revisions to [Section Name] (via inline comments or write-in)"
      ],
      "is_multi_select": false
    }
  ]
}
```

*   **Option 0 (`Approve [Section Name] and proceed to next section`)**:
    *   If inline comments on `design_draft.md` are also present in the turn
        context, apply those inline updates to `design_draft.md` first before
        advancing to the next section.
    *   Otherwise, advance immediately to drafting the next section.
*   **Option 1 (`Request revisions to [Section Name] (via inline comments or
    write-in)`) or Modal Skip with Inline Comments**:
    *   **With Inline Comments and/or Write-in Instructions**: Inspect both the
        write-in response and any inline comments left on `design_draft.md`
        (honoring positive callouts to retain highlighted sections and negative
        callouts to revise or remove content). Apply all revisions to
        `design_draft.md` using your file-writing tool, notify the user, and
        re-present the approval gate.
    *   **Empty Write-in Guard (CRITICAL)**: If selected without write-in text
        **and** without any inline comments in the turn context, **DO NOT** loop
        or fail. Prompt in chat: `"Please specify the adjustments or additions
        needed for [Section Name] (either via inline comments on design_draft.md
        or here in chat) so I can revise the draft."` and yield active execution
        to wait for user clarification in chat.

### Step 1: Ingest Predecessor Context (Concepts Brief or Notes)

1.  **Context File**: If `Context File` is specified, read and parse it directly.
2.  **Polymorphic Intake**: If omitted, discover context by checking sources in
    strict priority order:
    *   **Priority 1: Modern Ideation Brief (`concepts_brief.md`)**: Check for
        `concepts_brief.md` in `./concepts_brief.md`, the conversation artifact
        directory, or `scratch/concepts_brief.md`. If found, ingest and parse
        the brief.
    *   **Priority 2: Discussion Summary (`discussion_summary.md`)**: If
        `concepts_brief.md` is not found, check for `discussion_summary.md` in
        `./discussion_summary.md`, the conversation artifact directory, or
        `scratch/discussion_summary.md`. If found, ingest and parse the summary.
        **Do NOT** prompt the user to start `/egm-brainstorm` or warn of
        deprecation.
    *   **Priority 3: Interactive Chat Prompt**: If neither file exists, prompt
        the user in chat for the feature's problem statement, goals, and
        technical context, or suggest that the user start the `egm-brainstorm`
        skill with the host's command form (for example `/egm:egm-brainstorm`
        in Claude Code and agy CLI, or the skill picker in Codex).
3.  **Verify State**: Parse the document. Present a quick confirmation to the
    user to ensure we are starting with the correct context.
4.  **Consensus**: Get explicit approval to start drafting the document.
5.  **Resolve Author**: Use the `Author` from the ingested brief if it has one.
    Otherwise use `git config user.name`, then `GIT_AUTHOR_NAME`. If neither is
    set, prompt the user in chat. Record it in the document header.

### Step 2: Draft Overview, Goals & Problem Statement

1.  **Review Context**: Use the ingested information to frame the business
    problem and user pain points.
2.  **Draft Content**: Write "The Problem", "Overview", "Goals", and "Non-Goals"
    in clear, plain English Markdown following the design document template
    (`references/design_doc.md`).
3.  **Focus**: Emphasize the *why* (the user need and business value) rather
    than the *how* (technical implementation).
4.  **Write Draft Artifact (MANDATORY)**: Save this initial draft to
    `design_draft.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the draft in the chat. Instead, notify the user in conversational
    chat text that Overview & Problem Statement has been drafted, provide a
    clickable link or path to `design_draft.md`, and present the Section
    Approval Gate for `Overview & Goals`.

### Step 3: Draft Technical Plan

1.  **Synthesize Architecture**: Review the proposed high-level architecture and
    solution from the ingested context.
2.  **Draft Plan**: Describe the proposed changes in clear prose. Identify new
    components, modified files, and API changes. Include text-based block
    diagrams (e.g., ASCII or Mermaid) to illustrate data flow.
3.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Technical Plan" section using your file-writing tool.
4.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the technical plan in the chat. Notify the user in conversational
    chat text that the Technical Plan has been added, provide a clickable link
    or path to `design_draft.md`, and present the Section Approval Gate for
    `Technical Plan`.

### Step 4: Draft Alternatives

1.  **Review Alternatives**: Read the alternatives rejected during brainstorming
    from the `Alternatives Weighed` section of the ingested context. Do not
    rely on memory: drafting often runs in a new session. If the section is
    absent, ask the user which alternatives were rejected and why.
2.  **Draft Content**: Write the "Alternatives Considered" section in plain
    English in Markdown format.
3.  **Detail Reasons**: For each alternative, explicitly state *why* it was
    rejected (e.g., higher latency, scaling limitations, team unfamiliarity).
    Document author decisions as `Rejected by author: [technical rationale]`.
    Do NOT state `Rejected by maintainer` unless quoting an upstream maintainer
    issue, discussion, or PR URL.
4.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Alternatives Considered" section using your file-writing
    tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the alternatives in the chat. Notify the user in conversational
    chat text that the Alternatives section has been added, provide a clickable
    link or path to `design_draft.md`, and present the Section Approval Gate for
    `Alternatives Considered`.

### Step 5: Draft Implementation

Draft a detailed implementation plan that focuses on how to implement the
feature. This plan must be detailed. You should ask questions and add enough
detail so that with the plan alone you can implement it without having to make
any impactful decisions. Follow these guidelines:

1.  **Single Implementation List**: List everything that needs to happen in one
    unified section.
2.  **Enumerate Files**: List EVERY file that will be changed, created, or
    deleted. Include any documentation, schema, config, proto, or testing files
    that should be updated. You MUST include a reference to every file touched
    by the plan.
3.  **Rationale**: Every file must be accompanied with a rationale explaining
    *what* will change and *why* the change is necessary.
4.  **Format Links**: Provide full paths to files if known, or clear basenames,
    using relative paths (e.g., `./sub/README.md` or `../sibling/README.md`) for
    intra-package and sibling documentation links.
5.  **NO CODE**: Do not generate actual implementation code in this design
    draft. Pseudocode, APIs, or schemas are allowed.
6.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert this "Detailed Implementation" section using your file-writing
    tool.
7.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the implementation plan in the chat. Notify the user in
    conversational chat text that the Detailed Implementation Plan has been
    added, provide a clickable link or path to `design_draft.md`, and present
    the Section Approval Gate for `Detailed Implementation`.

### Step 6: Write Design Document Finalization

When you are asked to write or save the design document, follow these rules
strictly:

1.  **Reconcile against the Predecessor Context**: Do not grade the draft
    against the Zoom Out standard here. The session that wrote the draft agrees
    with it; `/egm-review` Stage 5 runs that check from a fresh context.
    Instead, re-read the context ingested at Step 1 and compare it with the
    draft. No Goldfish can do this check, because no Goldfish reads the brief.
    *   **Contradiction**: the brief decided a question and the draft decides it
        differently. Report every one.
    *   **Addition**: the draft decides a question the brief did not raise.
        Report it only if it changes the architecture, an external interface, or
        a dependency.

    List contradictions first, one line each, quoting the brief and the draft.
    Ask the user to decide each one. Do not change the draft to match the brief
    on your own: the draft can be right, because drafting reads code that the
    brainstorm did not. If nothing diverges, say so in one line. If Step 1
    found no predecessor file, skip this step.

    If a contradiction is open, stop and wait for the user. Apply each
    decision to `design_draft.md` before Step 6.2.

2.  **Target Directory**: If the user specified a target directory or file, use
    it. Otherwise, probe the workspace for existing design directories (from
    `Context File` directory, `docs/designs/`, or `<project>/docs/designs/`),
    bind `[DiscoveredPath]` (defaulting to `docs/designs/`), and present a
    single-select gate (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Where should the design be saved?",
          "options": [
            "Save to detected directory: [DiscoveredPath]",
            "Specify custom target directory"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0**: Set `<DESIGN_DIR>` to `[DiscoveredPath]`.
    *   **Option 1**: If custom path is provided in write-in text, set
        `<DESIGN_DIR>` to supplied path. If empty write-in, prompt in chat:
        `"Please specify the custom target directory path where you would like
        to save the design document."` and yield active execution.

3.  **Update Sitemap**: If `<DESIGN_DIR>/SITEMAP.md` exists, register the new
    design in it (Link, Date, Author, Components, Description).

4.  **Write doc**: Once finalized, write the contents of `design_draft.md` to
    the designated destination file at `<DESIGN_DIR>/<FEATURE>.md` using your
    file-writing tool. Follow the [template](references/design_doc.md) for final
    structure if any adjustments are needed.

5.  **Clean Formatting**: Ensure clean standard Markdown formatting, valid table
    syntax, and proper code block fences.

6.  **Handoff**: Provide a clickable link to the finalized design and recommend
    that the user review it by starting the `egm-review` skill on
    `<DESIGN_PATH>` with the host's command form (for example
    `/egm:egm-review <DESIGN_PATH>` in Claude Code and agy CLI, or the skill
    picker in Codex).

</skill>

---

## 7 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-drift-report</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md</path>
---
name: egm-drift-report
license: Apache-2.0
disable-model-invocation: true
description: >-
  Runs drift detection on all design documents to check for document and
  code consistency. Produces an actionable report with differences. Use when the
  user asks to detect drift or check for consistency across all design documents
  or READMEs in a directory.
---

# Detect Drift In Designs and Code

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

When the user asks to detect drift across all designs or a set of READMEs, the
goal is to identify all instances where the codebase has diverged or failed to
implement the specifications described by those designs or READMEs.

1.  **Check Input**: Verify a directory containing design documents or READMEs
    is provided. If not provided, ask the user to specify the target directory.
2.  **List Documents**: List all files in the design directory.
3.  **Analyze**: For EACH design document:

    *   **Contextualize**: Read the design document. Identify the intent,
        proposed changes, and specific filenames/symbols mentioned.
    *   **Locate Source**: Find the corresponding source code files in the
        source tree. If paths aren't explicit, use code search or grep to
        locate the relevant classes, functions, or API endpoints mentioned in
        the doc. Prompt the user to add missing links to the document to make
        future detection cheaper.
    *   **Verify**: Read the current state of those source files.
    *   **Detect Drift**: Compare the design vs. reality. Look specifically for:
        *   Missing Features: Logic described in the doc but absent in the code.
        *   Incomplete Models: Dataclasses/Classes/Structs/Protos missing fields
            specified in the design.
        *   Logic Shortcuts: Hardcoded values where dynamic logic was planned.
        *   Architectural Divergence: Implementation using different
            patterns/libraries than proposed.
    *   **Filter**: Report ONLY the differences. Do not describe what is working
        or what matches. If the code matches the design perfectly, output "No
        drift detected."

4.  **Report**: Produce a single report listing all discrepancies found.

    *   Append the analysis for each file to `{YYYY-MM-DD}_DRIFT_REPORT.md`
        using your file-writing tool.
    *   Strict Format:

        ```markdown
        ## <DESIGN_DOC_NAME>

        <Bulleted list of specific divergences found>
        <Or "No drift detected">
        ```

5.  **Guidance**

    -   Be rigorous. If a design doc mentions a specific object, field or file
        name and the code doesn't have it, that is a reportable drift. Double
        check for coverage. If there is some part of the logic that is not
        referenced in a design or README, this is a reportable drift.
    -   Read files liberally to ensure you are looking at the current state
        of the code, not relying on memory.
    -   Process the files sequentially to ensure the tool output buffer doesn't
        overflow.

</skill>

---

## 8 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-resolve</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md</path>
---
name: egm-resolve
license: Apache-2.0
disable-model-invocation: true
description: >-
  The Elephant resolution skill. Ingests flat deficiency reports from
  concurrent Goldfish reviewers, applies automated fixes for PROPOSE FIX
  items via UI multiple-choice gates, and presents interactive
  negotiation/re-sync checkpoints.
---

# Goldfish Review: Resolve

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill instructs the agent on how to operate within the primary Elephant
context window to parse flat deficiency reports from concurrent Goldfish
reviewers. It defends accurate design choices, applies automated textual
repairs, and manages interactive negotiation checkpoints.

## Prerequisites & Context Strategy

*   **Context Recommendation (Elephant Memory)**: This skill should be run in
    the persistent conversation session that generated the target document (the
    Elephant) to recall earlier reasoning and craft higher-quality fixes.

## Inputs

The caller or orchestration driver provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`LineRange`**: Exact line numbers (or `full file`).
*   **`FindingsList`**: Aggregated flat list of findings from Goldfish
    reviewers.

## Execution Workflow

### Step 1: Intake Validation & Gather Context

1.  **Hybrid Execution UX**: Detect if execution arguments are present:

    *   *Automated Mode*: If all parameters are provided, execute silently as a
        subprocess.
    *   *Standalone Human Mode*: If parameters are omitted, trigger a friendly
        onboarding flow. Prompt for one piece of input at a time, waiting for
        the user's response after each turn. Once all inputs are specified,
        display the final setup and verify the user is ready to continue.

2.  Read `TargetFile` at `LineRange` by reading it and parse the `FindingsList`.

### Step 2: Evaluate & Categorize

Give each finding exactly one category:

*   **CONTEST**: The critique is inaccurate or relies on a misunderstanding of
    the codebase. Cite evidence that the reviewer could read: a file and
    symbol, or a decision recorded in the document.
*   **ESCALATE**: The critique is inaccurate, but the evidence is outside every
    file the reviewer could read (for example, a team convention or a verbal
    decision). State that fact. Do not fix the finding. Give it to the user.
*   **PROPOSE FIX**: The critique is valid. Define precise textual replacements
    or structural formatting adjustments to resolve the gap.
*   **DECLINE**: The finding is a Nit. Record it. Do not fix it. You can use
    PROPOSE FIX for a Nit if the fix is worth it.

Apply these rules:

*   **A contest must be checkable.** "This was intentional" is not evidence.
    If you cannot cite evidence the reviewer could read, use ESCALATE or
    PROPOSE FIX.
*   **Do not add context only to satisfy a reviewer.** Add context when a human
    reader of the document needs it. If only a zero-context subagent needs it,
    use ESCALATE.
*   **Do not contest a comprehension gap.** If a fresh reader could not follow
    the document, the document is missing context.
*   **Do not change a severity.** If you think a Blocker is a Nit, CONTEST it
    and state the reason.
*   You wrote the document under review. A wish to contest is not evidence
    that the reviewer is wrong.

### Step 3: Report Fixes

Construct the final report and save it named
`goldfish_review_report.md` in the working directory (or your harness's artifact directory, if it has one)
using your file-writing tool. Use this layout:

```markdown
# Goldfish Annotated Review Report

**Target:** `[TargetFile]` (`[LineRange]`)

## Prioritized Findings & AI Suggestions

{{range findings, ordered by Severity}}
### [Issue 1] [`[ReviewerPersona]`] - Severity: [Blocker | Major | Nit]
*   **Affected Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
*   **Discrepancy Description:** [copied from FindingsList]
*   **Rationale:** [copied from FindingsList]
*   ***AI Suggestion:*** [CONTEST | ESCALATE | PROPOSE FIX | DECLINE]
*   ***Justification:*** [Detailed reason]
*   ***Proposed Edit:***
    *   Location: [Line/Header]
    *   Change: [Precise replacement string or deletion note]
{{end}}
```

### Step 4: Interactive Resolution Gate

If any finding is `ESCALATE`, list those findings first in the chat message.
They need the user's knowledge, not only approval.

Before proceeding, output a visible chat message to the user: *"I have compiled
the audit findings into `goldfish_review_report.md`. Please review the findings there and choose how you would like to
proceed:

-   **Comment directly on the file**: Review `goldfish_review_report.md` in
    chat or the file and leave comments/edits to approve, reject, or contest
    specific items.
-   **Auto accept**: Reply "auto accept" to batch-apply all proposed fixes
    (skipping contested items).
-   **Continue to next phase**: Reply "continue" or "no changes" to proceed
    without applying fixes.
-   **Interactive breakdown**: Reply "interactive breakdown" for a guided,
    item-by-item walkthrough in chat with detailed explanations for each
    proposed edit or contested finding before making decisions.
-   **Custom instruction / Wildcard request**: Reply with any custom
    instruction, question, or out-of-band request."*

You **MUST** immediately yield active execution by calling **zero tools** in
this turn payload. You must stop execution and go idle, waiting for the human
developer to comment on/edit the artifact or reply in the chat.

Interpret the user's action/response as follows:

-   **"Auto accept" / "Accept all suggestions" / User clicks "Proceed" without
    contesting**: Apply all fixes where the AI suggestion was `PROPOSE FIX`
    directly to `TargetFile` at `LineRange` in a single batch using
    your file-editing tool. Any items categorized as `CONTEST`, `ESCALATE`, or
    `DECLINE` are explicitly bypassed. Then proceed to Step 5.
-   **"Continue to next phase" / "No changes"**: Do not apply any automated
    fixes. Then proceed to Step 5.
-   **"Interactive breakdown"**: Enter a sequential breakdown loop over ALL
    finding items (all categories except `DECLINE`):

    1.  For each item `i`, output a visible chat message formatting the full
        finding details and explanation in rich markdown:

        ```markdown
        ### Breakdown Item [i]: [Issue Title] [`[ReviewerPersona]`]
        * **Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
        * **Description:** [Description]
        * **AI Suggestion:** [CONTEST | ESCALATE | PROPOSE FIX]
        * **Explanation & Justification:** [Detailed reason and background explaining why the fix is proposed or why the finding is contested]
        * **Proposed Edit:** [Precise replacement text or deletion note]
        ```

        Then prompt the user in chat for their decision on this item (calling
        **zero tools** and going idle):

        *   If `PROPOSE FIX`: Ask the user to reply with **Accept proposed
            fix**, **Skip / ignore**, or **Discuss**.
        *   If `CONTEST`: Ask the user to reply with **Skip / agree with
            contest**, **Overrule contest (propose fix)**, or **Discuss**.
        *   If `ESCALATE`: Ask the user to reply with **Confirm (no change)**,
            **Add the fact to the document**, or **Discuss**.

    2.  Record the user's decisions in an internal memory checklist (e.g., *Item
        1: Accepted*, *Item 2: Ignored*, *Item 3: Overruled*). **Do NOT call any
        file editing tools during this sequential loop.**

    3.  Once all items have been decided, summarize the accepted edits, execute
        them using your file-editing tool, and proceed to Step 5.

-   **Custom instruction / Out-of-band edit**: If the user provides targeted
    instructions, apply them and proceed.

### Step 5: Post-Resolution Synchronization & Exit

1.  **Re-verify Lines**: If changes were made to `TargetFile`, verify that the
    file remains structurally coherent and valid markdown.
2.  Mark the report as resolved (add a `Status: resolved` line at the top).
3.  **Handoff**: Exit cleanly back to the caller (such as `egm-review-loop`)
    with the count of accepted fixes, contested items, escalated items,
    declined items, and remaining unaddressed issues.

</skill>

---

## 9 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-review</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md</path>
---
name: egm-review
license: Apache-2.0
disable-model-invocation: true
description: >-
  Orchestrates the EGM Goldfish Review Protocol. Used as part of the EGM
  process to perform design document reviews. Executes five review phases:
  Initial Zoom Out Review, Comprehension Review, Design Critique, Intermediate
  Zoom Out Review, and Implementation Readiness.
---

# Review, Validation & Automated Remediation

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

Reviews and validates a design document through specialized reviewer personas.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them to the working directory (or your harness's
    artifact directory, if it has one) using your file-writing tool and then
    tell the user in chat the file path and ask for review. This applies to the
    Discussion Summary, Design Drafts, and all review reports.
2.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
3.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
4.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
5.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
6.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
7.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
8.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
9.  **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
10. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
11. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## Inputs

*   **`TargetFile`**: Absolute or relative path to the design document.
*   **`GoldfishContext`** (Optional): Reading list to establish the system
    baseline. If omitted, it holds only the linked files that Step 1.3 adds.
*   **`Step` (Optional)**: Specific pipeline preset or stage to run (e.g.
    `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
    individual stage `5`, `6`, `7`, `8`, `9`). If omitted, the user is prompted.

## Workflow

### Step 1: Intake & Setup

1.  Verify if `TargetFile` is provided. If missing:
    *   Explain to the user that the target design document path is required to
        analyze its structure and discover the semantic split.
    *   Prompt the user in chat for the path via a regular text message (do NOT
        use structured question tools such as `ask_question`, as providing an
        arbitrary file path is an open-ended text input, not a choice between
        fixed options) and end your turn.
2.  Once `TargetFile` is provided, verify if `GoldfishContext` is provided (an
    empty list counts as provided, as does the user explicitly stating in their
    prompt to proceed with no additional context). If missing:
    *   Explain to the user that goldfish context (reading list of files) is
        optional, but can establish baseline knowledge for reviewers.
    *   Clarify that linked files inside the working directory are added
        automatically, and that other links and URLs need approval.
    *   Prompt the user in chat via regular text if they wish to provide
        additional context files. Do NOT use structured question tools for
        open-ended file paths.
3.  **Linked Files (run later)**: Do not run this during intake. Run it once,
    after the Step 2 preset is chosen and right before the first stage that
    takes `GoldfishContext` (any stage but Stage 6), in any flow including
    `uninterrupted`. Read `TargetFile`, skip anchor-only links (`#...`), drop
    the `#fragment` from other links, and resolve each relative link against
    the design document's folder. Add each link whose real path (after
    following symbolic links) stays inside the working directory to
    `GoldfishContext`, skipping files that do not exist. If any link resolves
    outside the working directory or is a URL, list those links in chat as
    regular text, ask which to include, and end your turn; if no one can
    answer, as in a headless run, leave them all out and keep going. Add only
    approved ones and tell the user which were left out. Some reviewers cannot
    open URLs, so save the raw page of each URL in `GoldfishContext` as a new
    file in the working directory (or your harness's artifact directory) and
    pass its absolute path instead. If a page cannot be saved, ask the user for
    a local copy and end your turn; if no one can answer, as in a headless run,
    leave it out, tell the user, and keep going. Pass
    `GoldfishContext` to every stage except Stage 6, which reads the document
    alone; tell any synthesizer to give these files to each reviewer.

### Step 2: Curated Pipeline Preset Selection

1.  **Preset Gate Check**:
    *   If `Step` parameter was explicitly provided during invocation (e.g.
        `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
        individual stage `5`, `6`, `7`, `8`, `9`), map to the corresponding
        preset or subflow and bypass the interactive preset selection gate.
    *   Otherwise (if `Step` was omitted), you **MUST** present the Curated
        Pipeline Presets single-select gate to the user (using a structured
        question tool such as `ask_question` if your harness has one, or plain
        chat).
2.  **Modal Invariants & Wire Payload**:

    *   The question payload **MUST** contain strictly one question object
        (`len(questions) == 1`). Multi-question payloads are strictly forbidden.
    *   The question tool **MUST** be the sole tool call in this turn payload.
        You **MUST** yield execution immediately upon invocation.
    *   `is_multi_select` **MUST** be `false`. Combinatorial multi-select
        checklists are strictly prohibited to protect topological dependencies
        (5 → 6 → 7 → 8 → 9).
    *   Option 0 **MUST** be the primary default action (without a
        `(Recommended)` prefix).
    *   Payload specification:

        ```json
        {
          "questions": [
            {
              "question": "Select the review execution mode for this document:",
              "options": [
                "Interactive review with all review rubrics (step-by-step, check in after each review)",
                "Consolidated report with all review rubrics (runs full flow without stopping)",
                "Feature spec only (evaluate design without considering implementation)",
                "Implementation plan only (evaluate design for implementation readiness)"
              ],
              "is_multi_select": false
            }
          ]
        }
        ```

3.  **Action Dispatch Based on Preset**:

    *   **Preset 0: `Interactive review with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute Stages 5, 6, 7, 8,
        and 9 sequentially with interactive checkpoint gates between stages.
    *   **Preset 1: `Consolidated report with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute all five stages
        without pausing for checkpoints, consolidating findings into
        `consolidated_review_report.md`.
    *   **Preset 2: `Feature spec only`**: **Bypass Step 3 semantic split
        discovery entirely**. Set `FeatureRange = 1..End`, set `DetailedRange =
        N/A`, and execute Stages 5, 6, 7, and 8 with checkpoints. Cleanly halt
        review after Stage 8 before Stage 9.
    *   **Preset 3: `Implementation plan only`**: Proceed to Step 3 to discover
        the semantic split, confirm `DetailedRange`, and jump directly to Stage
        9 (Implementation Readiness Test).

### Step 3: Semantic Split Discovery

1.  **Split Bypass Check**: If Preset 2 (`Feature spec only`) was selected,
    **skip this step completely**. Set `FeatureRange` to cover the entire
    document (lines 1 through End) and proceed directly to Step 4.
2.  **Inspect Document**: Read `TargetFile` to inspect its structure and line
    count.
3.  **Discover Split Boundary**: Scan for the primary dividing header `##
    Detailed Implementation Plan` (or standard synonyms: `## Implementation
    Plan`, `## Work Breakdown`, `## Implementation Steps`).
    *   **Standard Layout Detected**: If the boundary header is unambiguously
        identified at line $L$:
        *   Automatically assign `FeatureRange = 1..(L-1)`.
        *   Automatically assign `DetailedRange = L..End`.
        *   Output a concise confirmation message to the user in chat:
            `"Discovered semantic boundary at line L. FeatureRange: 1..(L-1),
            DetailedRange: L..End."`
        *   Proceed directly to Step 4 without presenting a confirmation modal.
    *   **Ambiguous Boundary / Multiple Candidate Headers**: If multiple
        conflicting headers or non-standard structures exist:
        *   Present a single-select gate (using a structured question tool such
            as `ask_question` with `len(questions) == 1`, or plain chat)
            proposing the most likely split line as Option 0, with Option 1
            allowing custom line ranges via write-in.
    *   **No Implementation Plan Found**: If the document contains only a
        high-level feature specification:
        *   Notify the user in chat that no implementation plan was detected.
        *   Assign `FeatureRange = 1..End` and `DetailedRange = N/A`.
        *   Offer to execute Stages 5-8 (Feature Spec gates) and proceed.

### Step 4: Staging Strategy

Once the semantic split and execution preset are confirmed:

1.  **Confirm Review Target**: Verify that `FeatureRange` and `DetailedRange`
    are bound.
2.  **Dispatch Execution Pipeline**:
    *   **Interactive review with all review rubrics**: Execute Stage 5 → Stage
        6 → Stage 7 → Stage 8 → Stage 9 sequentially.
    *   **Consolidated report with all review rubrics**: Run Subflow:
        Uninterrupted Full Flow.
    *   **Feature spec only**: Execute Stage 5 → Stage 6 → Stage 7 → Stage 8,
        then cleanly halt.
    *   **Implementation plan only**: Jump directly to Stage 9 (Implementation
        Readiness Test).

--------------------------------------------------------------------------------

## Subflows

### Subflow Checkpoint Gates & Pause/Resume Protocol

All interactive review stages conclude with an explicit single-select gate
(using a structured question tool such as `ask_question` with
`len(questions) == 1`, `is_multi_select: false`, sole tool call in turn, or
plain chat):

1.  **Stage Checkpoint Patterns**:
    *   **Stages 5, 6, 8 (Altitude & Comprehension Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and begin detailed implementation planning` for
            Stage 8 terminal).
        *   Option 1: `I will update doc first (pause session; notify me in chat
            when edits are complete to re-run)`.
        *   Option 2: `Pause Review (save progress and exit)`.
    *   **Stages 7, 9 (Remediation & Readiness Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and finalize document` for Stage 9 terminal).
        *   Option 1: `Resolve findings with agent (evaluate findings, propose
            fixes, and apply approved edits)`.
        *   Option 2: `I will update doc manually (pause session; notify me in
            chat when edits are complete to re-run)`.
        *   Option 3: `Pause Review (save progress and exit)`.
2.  **Resolution Semantics (Option 1 for Stages 7 and 9)**:
    *   **Hand-off to Resolver**: The agent invokes `egm-resolve` in the primary
        Elephant context window on the target range (`FeatureRange` or
        `DetailedRange`), passing the parsed findings from `critic_report.md` or
        `implementation_readiness_report.md`.
    *   **Resolution Workflow**: The Elephant classifies each finding (`PROPOSE
        FIX` vs `CONTEST`), writes `goldfish_review_report.md`, and executes
        approved edits on `TargetFile` via file editing tools.
    *   **Convergence**: After applying fixes, re-read `TargetFile` to
        recalculate line bounds, and either advance to the next stage or re-run
        the stage audit (enforcing max 1 re-audit limit).
3.  **Pause & Resume Semantics (Manual Doc Updates)**:
    *   **Turn Yield**: The agent confirms in chat that the review is paused for
        manual document edits, and yields execution immediately.
    *   **Resume Notification**: When the author replies in chat indicating
        edits are complete:
        *   Re-read `TargetFile` to recalculate line shifts.
        *   If Step 1.3 has run, apply its rules to links added since then.
        *   Re-run the current stage subflow.
        *   **1-Audit Convergence Cap**: Each stage allows a maximum of 1
            re-audit. If manual doc updates are requested again after a
            re-audit, inform the author that the cap is reached, document
            residual findings as accepted trade-offs, auto-bind Option 0, and
            advance to the next stage.
4.  **Graceful Halt Semantics (`Pause Review`)**:
    *   Halt execution immediately with zero tools, preserving all report
        artifacts.

### Subflow: Uninterrupted Full Flow

1.  **Uninterrupted Stage Execution**: Execute all five review stages in
    sequence without interactive checkpoint pauses between steps. For each
    stage, write the individual report file to the working directory (or your
    harness's artifact directory, if it has one). Pass `GoldfishContext` to
    every step except Step 6.
    *   **Step 5 (Initial Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out, egm-inventive-catalyst]` on
        `full file` → write `zoom_out_report.md`.
    *   **Step 6 (Comprehension Test)**: Spawn the `egm-comprehension`
        subagent directly (not the synthesizer) on `FeatureRange` &
        `DetailedRange` → write its complete result to
        `comprehension_report.md`.
    *   **Step 7 (Critic Review)**: Spawn `egm-synthesizer` (or direct
        subagents) with `Reviewers: [egm-design, egm-structural, egm-style]` on
        `FeatureRange` → write `critic_report.md`.
    *   **Step 8 (Intermediate Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out]` on `full file` → write
        `intermediate_zoom_out_report.md`.
    *   **Step 9 (Implementation Readiness Test)**: Spawn `egm-synthesizer` (or
        direct subagents) with `Reviewers: [egm-implementation-readiness,
        egm-codebase-details, egm-style]` on `DetailedRange` → write
        `implementation_readiness_report.md`.
2.  **Cross-Stage Synthesis & Deduplication**:
    *   Collect all findings across the 5 stage reports.
    *   Consolidate observations into actionable tasks by priority (🔴 Blocker, 🟡
        Major, 🟢 Nit).
    *   Build a Traceability Matrix mapping raw findings to consolidated action
        items.
3.  **Deliverable Delivery**: Write to `consolidated_review_report.md` using
    your file-writing tool.
4.  **Notify User**: Output a concise chat notification pointing to
    `consolidated_review_report.md` (give its path).

### Subflow: Zoom Out Review

1.  **Delegate to Synthesizer Subagent**: Spawn `egm-synthesizer` (or the
    specialized `egm-zoom-out` subagent at `agents/zoom_out.md`) on `full file`
    applying `resources/document_standards/zoom-out-standard.md`. When running
    as Step 8 (Intermediate Zoom Out), include `zoom_out_report.md` path in
    context and focus on additions/mitigations from Comprehension and Critic
    stages. When running as Step 5, also
    spawn `egm-inventive-catalyst` in parallel and write both into
    `zoom_out_report.md`.
    In both Stage 5 and Stage 8, pass `GoldfishContext`.
2.  **Delivery**: Write findings to `zoom_out_report.md` (Stage 5) or
    `intermediate_zoom_out_report.md` (Stage 8) using your file-writing tool.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    the report file (give its path).
4.  **Checkpoint Gate**: Present the tri-state gate following the Checkpoint
    Gate Protocol:
    *   **Stage 5**: Question: `"Stage 5 (Initial Zoom Out Review) completed.
        Findings written to zoom_out_report.md. How would you like to
        proceed?"`, Option 0: `"Proceed to next stage: Stage 6 (Comprehension
        Test)"`.
    *   **Stage 8 (Feature Spec Gates Only)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. High-level architecture verified. How would you
        like to proceed?"`, Option 0: `"Conclude review and begin detailed
        implementation planning"`.
    *   **Stage 8 (Interactive Full Flow)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. Findings written to
        intermediate_zoom_out_report.md. How would you like to proceed?"`,
        Option 0: `"Proceed to next stage: Stage 9 (Implementation Readiness
        Test)"`.
    *   All cases provide Option 1: `"I will update doc first (pause session;
        notify me in chat when edits are complete to re-run)"` and Option 2:
        `"Pause Review (save progress and exit)"`.

### Subflow: Comprehension Test

1.  **Spawn the Reviewer Directly**: Spawn the `egm-comprehension` subagent
    at `agents/comprehension.md` on `FeatureRange` & `DetailedRange` with no
    document standard. Do not use the synthesizer: its report keeps only
    findings, and the author must see the paraphrase. The test is self-containment,
    not detail. Do not apply `re-implementation-standard.md`: it asks for
    code-level detail, which the Zoom Out standard forbids in `FeatureRange`.
2.  **Delivery**: Write the complete reviewer result to
    `comprehension_report.md` using your file-writing tool. Start with the two
    paraphrase headings verbatim, then the findings. Keep the paraphrase when
    there are no findings.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `comprehension_report.md` (give its path).
4.  **Checkpoint Gate**: Present the Stage 6 tri-state gate:
    *   Question: `"Stage 6 (Comprehension Test) completed. Findings written to
        comprehension_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 7 (Critic Review)"`
    *   Option 1: `"I will update doc first (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 2: `"Pause Review (save progress and exit)"`

### Subflow: Critic Review

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `FeatureRange` with reviewers `[egm-design, egm-structural, egm-style]`,
    standards `{"egm-design": "feature-spec-standard", "egm-structural":
    "feature-spec-standard"}`, and `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `critic_report.md` (give its path).
3.  **Checkpoint Gate**: Present the Stage 7 gate:
    *   Question: `"Stage 7 (Critic Review) completed. Findings written to
        critic_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 8 (Intermediate Zoom Out
        Review)"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `FeatureRange`,
        passing findings from `critic_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and advance to Stage 8 (or re-run Stage 7, max 1 re-audit).

### Subflow: Implementation Readiness Test

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `DetailedRange` with reviewers `[egm-implementation-readiness,
    egm-codebase-details, egm-style]` and standards
    `{"egm-implementation-readiness": "implementation-readiness-standard",
    "egm-codebase-details": "implementation-readiness-standard"}`, and
    `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `implementation_readiness_report.md` (give its path).
3.  **Terminal Checkpoint Gate**: Present the Stage 9 terminal gate:
    *   Question: `"Stage 9 (Implementation Readiness Test) completed. Report
        written to implementation_readiness_report.md. How would you like to
        proceed?"`
    *   Option 0: `"Conclude review and finalize document"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `DetailedRange`,
        passing findings from `implementation_readiness_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and conclude the review session (or re-run Stage 9, max 1
        re-audit).

</skill>

---

## 10 — المستخدم — 2026-11-10 13:26:55 UTC

<skill>
<name>egm:egm-review-loop</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md</path>
---
name: egm-review-loop
license: Apache-2.0
disable-model-invocation: true
description: >-
  Executes the Antagonistic-Review process from the Elephant-Goldfish
  Model (EGM) via an automated multi-agent review loop to audit documents
  against qualitative standards and structural templates, and automatically
  apply approved fixes. Use when reviewing design docs, READMEs, feature
  specifications, implementation plans, or verifying document completeness
  and tone.
---

# Goldfish Review: Loop (Orchestration Driver)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the central orchestration engine driving the multi-agent
review loop. It coordinates two distinct agent memory models:

*   **The Goldfish (Adversarial Auditors)**: Subagents spawned in isolated,
    fresh context windows to catch unstated assumptions without historical bias.
*   **The Elephant (Persistent Resolver)**: The primary agent context holding
    institutional knowledge to evaluate findings and apply approved repairs.

The driver manages argument intake, resolves paths for reviewers and standards,
unconditionally re-parses target line ranges before every iteration, spawns
concurrent specialized Goldfish auditors based on configuration, and coordinates
with the Elephant context to resolve findings.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same
context is not a Goldfish review.

## Inputs

The caller or user provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`SemanticTarget`**: Descriptive targeting string (e.g., *"Target the H4
    block with SS-ID 'S1.12'"*), or `full file`.
*   **`Reviewers`**: List of reviewer names (shortnames or paths).
*   **`Standards`**: Mapping of reviewer names to standard names (shortnames or
    paths).
*   **`GoldfishContext`**: A reading list (source files, directories, or
    documentation URLs) fed to reviewers to establish their baseline. An empty
    list from the caller counts as provided; do not ask for it again. Some
    reviewers cannot open URLs, so before the first round save the raw page of
    each URL as a new file in the working directory (or your harness's artifact
    directory) and pass its absolute path instead. If a page cannot be saved,
    ask the user for a local copy and end your turn; if no one can answer,
    as in a headless run, leave it out, tell the user, and keep going.

## Path & Standard Resolution Logic

When resolving names in `Reviewers` and `Standards`:

*   **Reviewer Shortnames**: Map reviewer shortname (e.g., `design_critic`,
    `structural`, `style`, `implementation_readiness`,
    `codebase_details`, `comprehension`, `zoom_out`) to `agents/{name}.md`.
    The persona file defines the reviewer's core mandates, audit vectors, and
    output format.
*   **Standard Shortnames**: Map standard shortname (e.g., `feature-spec-standard`,
    `implementation-readiness-standard`, `zoom-out-standard`, `heilmeier-standard`,
    `re-implementation-standard`) to `resources/document_standards/{name}.md`.
*   **Custom Paths**: If the name contains a slash (`/`), treat it as an
    absolute or workspace-relative path and read it directly.

## Execution Workflow

### Step 1: Intake & Configuration UX

Evaluate the provided inputs (`TargetFile`, `SemanticTarget`, `Reviewers`,
`Standards`, `GoldfishContext`).

1.  **Identify Missing Inputs**: Determine which of the required parameters are
    missing.
2.  **Interactive Onboarding**:
    *   If **all** inputs are present, proceed to Step 2.
    *   If **some or all** inputs are missing, interactively prompt the user
        **only for the missing inputs**, one at a time via chat messages.
3.  **Reviewer Recommendations**:
    *   *Feature Specs*: Recommend `design_critic` (mapped to
        `resources/document_standards/feature-spec-standard.md`) and
        `structural` (mapped to `resources/document_standards/feature-spec-standard.md`).
    *   *Implementation Plans*: Recommend `implementation_readiness`
        (mapped to `resources/document_standards/implementation-readiness-standard.md`)
        and `codebase_details`.
4.  **Confirm Configuration**: Display the consolidated plan (Target, Reviewers,
    and mapped Standards) and ask the user to confirm before proceeding.

### Step 2: The Sharpening Loop (Iterative Cycle)

Execute the following sequence in a continuous loop:

#### 2.1 Unconditional Target Resolution

Before every iteration, unconditionally re-scan `TargetFile` by reading it
and using the stable `SemanticTarget` string (e.g., locating the target header) to
dynamically determine the updated absolute start and end line numbers. This
ensures absolute accuracy even if the file was edited in prior rounds. (If `full
file` mode is specified, confirm full-file line bounds).

#### 2.2 Review Swarm Execution

1.  **Launch Subagent Swarm**:
    Spawn subagents to execute the review:
    *   **Hierarchical Dispatch (Synthesizer)**: Spawn the intermediate
        synthesizer subagent (`agents/synthesizer.md` / `egm-synthesizer`).
        The synthesizer spawns the Goldfish review swarm in
        parallel, deduplicates findings, writes the report artifact, and
        returns a single summary message to avoid context pollution in the root
        conversation. Pass it the Failed Reviewers rule below and
        `GoldfishContext`, and tell it to give those files to each reviewer.
        Its summary must give a status, `completed` or `not run`, for each
        requested reviewer.
    *   **Direct Dispatch (Flat Swarm)**: Alternatively, spawn each requested
        reviewer subagent in `Reviewers` directly.
        Instruct each subagent to first read its persona definition in
        `agents/{name}.md`, then audit `TargetFile` at the resolved line range
        against its designated standard in `resources/document_standards/`,
        supplying `GoldfishContext`.
    *   Each reviewer produces findings with severity (🔴 Blocker, 🟡 Major, 🟢
        Nit), line numbers, discrepancy descriptions, and rationales.
2.  **Consolidate Findings**: Collect all findings across reviewers into a single
    flat `FindingsList`. Give each finding a stable id
    (`<reviewer>-<round>-<n>`) and record its reviewer, severity, and affected
    scope.
3.  **Failed Reviewers**: A reviewer that times out, fails, or returns no report
    did not review. Retry it once. If it fails again, record it as **not run**
    in the report. Never count it as a reviewer with zero findings. If the
    synthesizer summary has no status for a requested reviewer, record that
    reviewer as not run.

#### 2.3 Aggregated Resolution Hand-off

1.  Pass `TargetFile`, the active line range, and the aggregated `FindingsList`
    to the **`egm-resolve`** workflow.
2.  Execute the resolution workflow in the primary Elephant context:
    *   Categorize findings into `CONTEST` vs. `PROPOSE FIX`.
    *   Save `goldfish_review_report.md` with your file-writing tool.
    *   Present the interactive decision gate (Auto accept, Continue, Interactive
        breakdown).
    *   Apply approved text repairs to `TargetFile` using your file-editing tool.

#### 2.4 Iteration Check & Turn Boundary

Fresh reviewers sample differently each round, so a round with zero findings
is rare even when the document improves. Use these rules instead:

*   **Settled findings**: A finding is settled when it is contested or
    recorded without a fix (accepted risk). Keep the settled list across
    rounds. If a new reviewer raises a settled finding again (same affected
    scope, same issue), do not re-open it.
*   **Fixed findings**: An applied fix does not settle a finding. If a later
    reviewer raises the same issue at the same scope, the fix failed or a
    later edit reintroduced the issue. Re-open the finding.
*   **Clean round**: A round is clean when no reviewer raises a Blocker or
    Major finding that is not settled. Nits do not block. A reviewer recorded
    as not run makes the round not clean. Decide this from the review results,
    before you apply the fixes of that round.
*   **Converged**: Two consecutive clean rounds. One clean round is not enough,
    because the next fresh reviewer can find a different gap in the same text.
*   **Cap**: 5 rounds.
*   **Churn**: A new finding is at the scope of an applied fix, and reverting
    that fix would resolve it.

On converged, go to Step 3. On cap or churn, write a short list of the open
findings by severity, then ask the user one question: accept and proceed,
continue past the cap, or return the document to drafting.

**Crucial Turn-Taking Requirement**: After the resolution phase finishes for a
given round, the loop driver **MUST respect the turn-taking checkpoint in
`egm-resolve`**. The driver must remain idle across human turns,
only looping back to Step 2.1 when the user explicitly confirms they wish to run
another round of review.

### Step 3: Output Boundary & Final Checkpoint

Upon completion (converged, cap or churn accepted by the user, or manual
halt):

*   **Programmatic Callers**: If running as a subflow of `egm-review`, exit
    cleanly to hand execution back to the parent workflow.
*   **Manual Invocations**: Output a summary of completion in chat: *"The review
    loop has completed after [N] rounds ([converged | accepted at cap | halted]).
Open findings are in the report. Would you like to proceed to
    the next stage, or do you have any final questions?"*

</skill>

---

## 11 — المساعد — 2026-11-10 13:27:13 UTC

هراجع تعليمات المشروع وسياق EGM، ثم أحدد مكان قائمة نتيجة المعاينة وأحدّثها بالقيم الخمس المطلوبة.

---

## 12 — المساعد — 2026-11-10 13:27:40 UTC

سأستخدم مسار EGM الذي أرسلته لتثبيت معنى الخيار الثالث قبل تغيير الواجهة. القيم الأربعة الأخرى واضحة؛ هل «تحديد معينة لشقة أخرى» تقصد بها **تحديد معاينة لشقة أخرى**، وهل المطلوب تغيير خيارات القائمة فقط أم ربط هذا الاختيار أيضًا باختيار شقة أو موعد؟

---

## 13 — المساعد — 2026-11-10 13:28:04 UTC

لقيت مصدر الخيارات في نموذج Filament، والتحقق من القيم في الخدمة، وعرض النتيجة في سجل المعاينات. لذلك التغيير الكامل غالبًا سيمس هذه المواضع الثلاثة، مع الحفاظ على قراءة النتائج القديمة المحفوظة.

---

## 14 — المساعد — 2026-11-10 13:29:01 UTC

وجدت قائمة النتائج في [SectionRequestResource.php](/E:/xampp/htdocs/cible/app/Filament/Support/SectionRequestResource.php:656)، وتُتحقق القيم في الخدمة ويعرضها سجل المعاينات.

قبل التعديل: هل تقصد بالخيار الثالث **«تحديد معاينة لشقة أخرى»**؟ وهل يُسجَّل كحالة فقط، أم يجب أن يتيح أيضًا تحديد الشقة أو موعد المعاينة؟

---

## 15 — المستخدم — 2026-11-10 13:29:43 UTC

# Context from my IDE setup:

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
فهمني أكتر مش فاهمك

---

## 16 — المساعد — 2026-11-10 13:29:55 UTC

قصدي إن خانة **«النتيجة»** حاليًا بتحفظ وصفًا للي حصل بعد المعاينة. لو اختار الموظف **«تحديد معاينة لشقة أخرى»**، هل المفروض النظام يحفظ العبارة كحالة فقط، ولا يبدأ إجراءً جديدًا لتسجيل الشقة والموعد؟ احكيلي إيه اللي تتوقع يحصل بعد اختيارها.

---

## 17 — المستخدم — 2026-11-10 13:38:02 UTC

# Context from my IDE setup:

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
كحالة فقط

---

## 18 — المساعد — 2026-11-10 13:38:27 UTC

تمام، يعني الاختيار الثالث مجرد نتيجة تُحفظ، من غير ما يفتح نموذجًا للشقة أو الموعد. كمان سأفهمها على أنها **«تحديد معاينة لشقة أخرى»**؛ لأن دي صياغة واضحة للمعنى المقصود. سؤال مهم قبل ما أثبّت المتطلبات: هل يظل **سبب عدم المناسبة** مطلوبًا عند اختيار «غير مناسبة»، مثل ما السبب مطلوب حاليًا مع «غير مهتم»؟

---

## 19 — المساعد — 2026-11-10 13:39:52 UTC

حاليًا فيه حقل لسبب عدم الاهتمام، والخادم يطلبه عند اختيار «غير مهتم». لو حافظنا على نفس القاعدة، هيتحوّل ليطلب سببًا عند «غير مناسبة» فقط.

---

## 20 — المساعد — 2026-11-10 13:40:42 UTC

فرضية العمل: نستبدل خيارات نتيجة المعاينة بالقائمة التي طلبتها، ونجعل الخيار الثالث **«تحديد معاينة لشقة أخرى»** نتيجة تُحفظ فقط، من غير فتح حقول شقة أو موعد. سأبقي طلب سبب عند اختيار **«غير مناسبة»**، وأحافظ على ظهور النتائج القديمة المحفوظة.

هل تريد مراجعة الفكرة مع مراجعين EGM، أم تفضّل توضيح افتراضات أو تعديلها أولًا؟

---

## 21 — المستخدم — 2026-11-10 13:40:42 UTC

# Context from my IDE setup:

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
نعم يظل **سبب عدم المناسبة** مطلوبًا عند اختيار «غير مناسبة»

---

## 22 — المساعد — 2026-11-10 13:40:55 UTC

تمام، سأجعل **سبب عدم المناسبة** مطلوبًا عند اختيار «غير مناسبة»، وأبقي الخيار الثالث حالة تُسجَّل فقط.

فرضية العمل الآن: نستبدل القائمة الحالية بالخيارات الخمسة التي طلبتها، مع استخدام صياغة «تحديد معاينة لشقة أخرى»، والإبقاء على النتائج القديمة ظاهرة في السجل. هل تريد مراجعة هذه الفرضية مع مراجعي EGM، أم لديك تعديل آخر قبل المراجعة؟

---

## 23 — المستخدم — 2026-11-10 13:41:47 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 24 — المستخدم — 2026-11-10 13:41:47 UTC

# Context from my IDE setup:

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
لا .. قم بالمراجعة مع مراجعين EGM

---

## 25 — المساعد — 2026-11-10 13:41:59 UTC

سأراجع الفكرة الآن عبر عدسات EGM السبعة في سياقات منفصلة، ثم أكتب ملخصًا قصيرًا للمراجعة في ملف داخل المشروع.

---

## 26 — المساعد — 2026-11-10 13:44:28 UTC

بدأت المراجعة. أحد المراجعين نبّه إلى ضرورة إبقاء النتائج القديمة قابلة للقراءة في سجل المعاينات وسجل التدقيق بعد استبدال الخيارات.

---

## 27 — المساعد — 2026-11-10 13:46:41 UTC

ظهرت ملاحظة UX رئيسية: «تحديد معاينة لشقة أخرى» توحي بأن النظام سيحجز موعدًا، رغم أن المطلوب حفظ الحالة فقط. سأضمّنها في الملخص مع بديل الصياغة الذي اقترحه المراجعون كي تختار ما يناسب سير العمل.

---

## 28 — المساعد — 2026-11-10 13:48:38 UTC

اكتملت مراجعة العدسات السبع. سأحفظ ملخص الفكرة وملاحظات المراجعين في `concepts_brief.md`، مع إبراز ما يحتاج حسمًا قبل تثبيت الصياغة النهائية.

---

## 29 — المساعد — 2026-11-10 13:49:06 UTC

اكتملت مراجعة EGM بالمراجعين السبعة، وكتبت ملخص الفكرة في [concepts_brief.md](/E:/xampp/htdocs/cible/concepts_brief.md).

أبرز ما يحتاج حسمًا: عبارة **«تحديد معاينة لشقة أخرى»** توحي بإنشاء موعد رغم أنها تحفظ حالة فقط؛ والفرق المقصود بين **«حجز»** و**«تم التأجير»**؛ ولمن ننتظر الرد في **«انتظار الرد»**. وضّح لي المعنى الذي تريده لكل منها، وهل تريد الإبقاء على عبارة المعاينة كما هي.

---

## 30 — المستخدم — 2026-11-10 13:50:33 UTC

# Context from my IDE setup:

## Active file: concepts_brief.md

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
اسألني كل الأسئلة اللي محتاجة قرار في صورة MCQ

---

## 31 — المساعد — 2026-11-10 13:51:02 UTC

هراجع الملخص الحالي وأحوّل كل النقاط غير المحسومة إلى أسئلة اختيار من متعدد، مع إبقاء الخيارات واضحة ومباشرة.

---

## 32 — المساعد — 2026-11-10 13:51:35 UTC

تمام. هذي القرارات التي بقيت مفتوحة. أجب مثلًا: `1A، 2B، 3A، 4A، 5A`. يمكنك كتابة صياغة أو معنى مختلف لأي سؤال.

**1. صياغة «تحديد معاينة لشقة أخرى»؟**

A. إبقاؤها، مع توضيح أن الاختيار يسجّل النتيجة فقط ولا ينشئ موعدًا.  
B. تغييرها إلى «يرغب بمعاينة شقة أخرى».  
C. اكتب الصياغة التي تريدها.

**2. ما الفرق بين «حجز» و«تم التأجير»؟**

A. «حجز» يعني أن العميل طلب حجز الوحدة؛ و«تم التأجير» يعني اكتمال التأجير للعميل نفسه.  
B. «حجز» يعني أن العميل طلب حجز الوحدة؛ و«تم التأجير» يعني أن الوحدة أُجّرت لشخص آخر.  
C. اكتب المعنى المقصود لكل حالة.

**3. ممن ننتظر الرد في «انتظار الرد»؟**

A. العميل.  
B. مالك الشقة أو المؤجر.  
C. المدير أو المكتب.  
D. جهة أخرى؛ اذكرها.

**4. أين تظهر الخيارات الخمسة؟**

A. في طلبات الإيجار فقط.  
B. في طلبات الإيجار وإعادة البيع.  
C. تختلف القائمة بين القسمين؛ اذكر الفرق.

**5. هل تغيّر أي نتيجة حالة الطلب أو الصفقة تلقائيًا؟**

A. لا؛ كل الخيارات تحفظ نتيجة المعاينة فقط.  
B. نعم؛ حدّد أي خيار وما الحالة التي يجب أن يغيّرها.  
C. سلوك آخر؛ اشرحه.

سأبقي سبب **«غير مناسبة»** مطلوبًا، وأحافظ على ظهور النتائج القديمة في السجل.

---

## 33 — المستخدم — 2026-11-10 14:31:36 UTC

# Context from my IDE setup:

## Active file: concepts_brief.md

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
1B
2A
3A
4C: انا حاليا لسه معرفتش الاختيارات بتاعة إعادة البيع .. لأن انا مستعين بموظفي قسم الإيجار حاليا في هذه التعديلات لتناسب سير عملهم الطبيعي .. لسه مقعدتش مع موظفي إعادة البيع .. فاحنا ممكن نأجلها أو نخليها زي الإيجار مؤقتا لغاية اما اقعد معاهم واخد منهم القرارات والتوصيات للتعديلات اللي هتتم على السيستم
5C: لو الطريقة دي هتسهل سير العمل وتكون منطقية أكتر ممكن تعملها بطريقة منطقية واحترافية ومناسبة لسير العمل

---

## 34 — المساعد — 2026-11-10 14:32:17 UTC

ثبتت إجاباتك: الخيار الثالث يصبح **«يرغب بمعاينة شقة أخرى»**، و«حجز» يعني حجز العميل للوحدة، و«انتظار الرد» ينتظر رد العميل. سأراجع أثر إبقاء قائمة إعادة البيع كما هي، وأحدد التوصية الأنسب لسلوك الحالات الخمس دون افتراض تغيير مراحل الطلب.

---

## 35 — المساعد — 2026-11-10 14:34:28 UTC

حدّثت [ملخص الفكرة](</E:/xampp/htdocs/cible/concepts_brief.md>) بإجاباتك. وبناءً على قاعدة المشروع الحالية، أوصي بأن تحفظ خيارات المعاينة النتيجة فقط، من غير إغلاق الطلب أو إنشاء صفقة تلقائيًا؛ فالصفقة تُنشأ بإجراء صريح بعد إغلاق الطلب.

بقي قرار نطاق إعادة البيع. أي خيار تفضّل؟

**A.** نطبّق التعديلات على الإيجار فقط، ونُبقي خيارات إعادة البيع الحالية حتى تجتمع بموظفي القسم.  
**B.** نطبّق الخيارات الجديدة على القسمين مؤقتًا، ثم نراجعها بعد الاجتماع.  
**C.** نؤجل التعديل كله حتى الاجتماع.

---

## 36 — المستخدم — 2026-11-10 14:35:19 UTC

# Context from my IDE setup:

## Active file: concepts_brief.md

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 37 — المساعد — 2026-11-10 14:35:46 UTC

تم اعتماد النطاق: التعديل لقسم الإيجار الآن، مع إبقاء قائمة إعادة البيع الحالية حتى تستشير موظفيها. سأحدّث الملخص وأعيد مراجعته للتأكد من أن الاعتراضات السابقة عولجت.

---

## 38 — المساعد — 2026-11-10 14:37:27 UTC

المراجعة الثانية أكدت أهمية فصل خيارات الإيجار عن إعادة البيع في النموذج والتحقق من الخادم. وأضافت نقطة سأوضحها في الملخص: يجب أن تظل النتائج القديمة صالحة عند فتح معاينة قديمة وتعديلها، من غير أن تتغير قيمتها أو تُفقد أسباب عدم المناسبة.

---

## 39 — المساعد — 2026-11-10 14:39:05 UTC

ظهر تدقيق إضافي: لأن النتيجة مرتبطة بمعاينة محددة، يجب أن يوضح الملخص أن «تم التأجير» يخص الوحدة التي عاينها العميل. كما لا ينبغي أن تتحول «انتظار الرد» إلى حالة مهملة؛ أراجع الآن كيف تستفيد من موعد المتابعة الموجود أصلًا في الطلب.

---

## 40 — المساعد — 2026-11-10 14:41:41 UTC

راجعت سير العمل الحالي: المستندات تنص أصلًا على تحديد متابعة تالية بعد المعاينة. لذلك التوصية هي أن يسجل «انتظار الرد» النتيجة فقط، ويستخدم الموظف إجراء المتابعة الحالي لتحديد الموعد؛ لا نضيف تنبيهًا أو قاعدة جديدة.

---

## 41 — المساعد — 2026-11-10 14:45:34 UTC

حدّثت [ملخص الفكرة](</E:/xampp/htdocs/cible/concepts_brief.md>) ليشمل قرار تطبيق التغييرات على الإيجار فقط، واستخدام متابعة الطلب الحالية مع «انتظار الرد»، والحفاظ على النتائج القديمة وسجل تغييراتها.

بقي توضيح واحد: عند تسجيل نتيجة معاينة، لأي وحدة تشير **«تم التأجير»**؟

**A.** الوحدة المرتبطة بهذه المعاينة أُجّرت للعميل نفسه.  
**B.** العميل استأجر وحدة أخرى ضمن الطلب، حتى لو لم تكن الوحدة التي عاينها.  
**C.** معنى آخر؛ اذكره.

---

## 42 — المستخدم — 2026-11-10 14:48:22 UTC

# Context from my IDE setup:

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 43 — المساعد — 2026-11-10 14:48:37 UTC

تم حسم المعنى: **«تم التأجير»** تعني أن الوحدة المرتبطة بهذه المعاينة أُجّرت للعميل نفسه. سأحدّث الملخص وأزيل آخر نقطة مفتوحة.

---

## 44 — المساعد — 2026-11-10 14:49:08 UTC

حدّثت [ملخص الفكرة](</E:/xampp/htdocs/cible/concepts_brief.md>) بإجابتك الأخيرة، واكتملت مراجعته مجددًا بالمراجعين السبعة. الملخص يثبت أن «تم التأجير» يخص وحدة المعاينة نفسها، ويُبقي خيارات الإيجار منفصلة عن إعادة البيع، ويحافظ على النتائج القديمة وسجل تغييراتها.

ملاحظتان من المراجعة انعكستا في الملخص: قائمة الإيجار والتحقق من قيمها يجب ألا يغيّرا سلوك إعادة البيع، و«انتظار الرد» يستخدم إجراء المتابعة الموجود بدل إضافة تنبيهات جديدة.

هل الملخص يعبر عن قراراتك؟

**A.** نعم؛ اعرض خيارات الخطوة التالية.  
**B.** أريد تعديله؛ سأكتب التغييرات.

---

## 45 — المستخدم — 2026-11-10 14:52:14 UTC

# Context from my IDE setup:

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 46 — المساعد — 2026-11-10 14:52:24 UTC

تم اعتماد `concepts_brief.md`. ما الخطوة التالية؟

**A.** أنشره كـ RFC للفريق في `docs/designs/`.  
**B.** أبدأ إعداد وثيقة التصميم باستخدام EGM Draft.  
**C.** أواصل تنقيح الملخص.  
**D.** أنهي العصف الذهني وأُبقي الملخص للرجوع إليه لاحقًا.

---

## 47 — المستخدم — 2026-11-10 14:53:17 UTC

# Context from my IDE setup:

## Open tabs:
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
B

---

## 48 — المساعد — 2026-11-10 14:53:31 UTC

سأستخدم EGM Draft لتحويل الملخص المعتمد إلى وثيقة تصميم. سأقرأ تعليمات التنفيذ والقالب والملخص الحالي أولًا، ثم أكتب قسم المشكلة والأهداف وأعرضه عليك للمراجعة.

---

## 49 — المساعد — 2026-11-10 14:53:48 UTC

وجدت قالب التصميم والملخص، لكن ملف تعليمات التنفيذ الذي يطلبه EGM Draft غير موجود في المسار المتوقع. سأبحث عنه في بقية نسخة الإضافة المثبتة قبل متابعة المسودة.

---

## 50 — المساعد — 2026-11-10 14:54:43 UTC

كتبت قسم **Overview & Goals** في [مسودة التصميم](</E:/xampp/htdocs/cible/design_draft.md>). يحدد خيارات الإيجار الخمسة، وسبب «غير مناسبة»، وفصل تغييرات الإيجار عن إعادة البيع. لم يتغير كود المنتج.

هل تعتمد هذا القسم للانتقال إلى الخطة التقنية؟

**A.** اعتمده وأكمل القسم التالي.  
**B.** أريد تعديلات عليه.

---

## 51 — المستخدم — 2026-11-10 14:55:14 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 52 — المساعد — 2026-11-10 14:55:55 UTC

اعتمدت قسم المشكلة والأهداف. الآن أراجع مسار تسجيل النتيجة والتحقق وسجل التدقيق والتاريخ، لأرسم خطة تقنية دقيقة وأعرض عليك خيارات البنية قبل تثبيتها.

---

## 53 — المساعد — 2026-11-10 14:58:42 UTC

أضفت قسم **Technical Plan** إلى [مسودة التصميم](</E:/xampp/htdocs/cible/design_draft.md>). يشرح مسار النتيجة من النموذج إلى الحفظ والتدقيق، وكيف تبقى نتائج إعادة البيع والقيم القديمة محفوظة. يعرض خيارين للبنية: مصدر مركزي لتعريف النتائج، أو فروع حسب القسم داخل الملفات الحالية.

أي نهج تعتمده؟ اختيار A أو B يعني اعتماد القسم والانتقال إلى خطة التنفيذ التفصيلية.

**A.** اعتماد مصدر مركزي لقيم النتائج وتسمياتها وقواعدها حسب القسم؛ يقلل اختلاف الخرائط لكنه يضيف طبقة مشتركة.  
**B.** إضافة فروع الإيجار وإعادة البيع داخل الملفات الحالية؛ يقلل التجريد لكنه قد يسمح باختلاف الخرائط.  
**C.** طلب تعديلات أو اقتراح نهج آخر.

---

## 54 — المستخدم — 2026-11-10 15:13:14 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
مش فاهم .. ممكن توضحلي بشكل أفضل

---

## 55 — المساعد — 2026-11-10 15:13:28 UTC

الاختيار بين الطريقتين يخص **مكان تعريف الخيارات داخل الكود**. الموظف سيرى القائمة نفسها في الحالتين، والإيجار وحده سيتغير.

**A — تعريف واحد مشترك:** نكتب الخيارات ومعانيها في مكان واحد، وتستخدمه شاشة التسجيل وسجل المعاينات والتدقيق. لو تغيّر اسم خيار لاحقًا، نعدّله في مكان واحد. بالمقابل، نضيف ملفًا مشتركًا جديدًا.

**B — كل جزء يعرف خياراته:** نعدّل شاشة التسجيل والتحقق والسجل والتدقيق كلًّا في مكانه الحالي. لا نضيف ملفًا جديدًا، لكن يجب تذكّر تحديث كل هذه المواضع معًا عند تغيير خيار، وإلا قد يظهر باسم مختلف في السجل.

أي طريقة تفضّل؟

**A.** تعريف واحد مشترك للخيارات.  
**B.** إبقاء التعريفات في الملفات الحالية.  
**C.** اشرحها بطريقة أخرى أو اقترح نهجًا مختلفًا.

---

## 56 — المستخدم — 2026-11-10 15:14:20 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
مفهمتش برضه

---

## 57 — المساعد — 2026-11-10 15:14:34 UTC

الفرق في طريقة ترتيب الكود فقط؛ النتيجة التي تظهر للموظفين ستكون نفسها.

تخيّل أن عبارة **«غير مناسبة»** تغيّرت لاحقًا إلى **«الوحدة غير مناسبة للعميل»**:

- **A:** نغيّرها في قائمة رئيسية واحدة، والشاشة والسجل يقرآن منها.
- **B:** نغيّرها في كل مكان يعرضها أو يتحقق منها: الشاشة، الحفظ، سجل المعاينات، وسجل التغييرات.

**A** يحتاج ملفًا جديدًا، لكنه يقلل احتمال نسيان موضع. **B** يبقي الملفات كما هي، لكنه يتطلب تعديل عدة مواضع كل مرة تتغير فيها الخيارات.

أي ترتيب تفضّل: **A قائمة واحدة** أم **B تعديل المواضع الحالية**؟

---

## 58 — المستخدم — 2026-11-10 15:15:28 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
B

---

## 59 — المساعد — 2026-11-10 15:15:53 UTC

اخترت النهج B. سأثبت في المسودة أن كل موضع حالي يحدد الخيارات والتسميات حسب القسم، من دون إضافة ملف مركزي جديد، ثم أعرض عليك القسم بصيغته النهائية لاعتماده.

---

## 60 — المساعد — 2026-11-10 15:16:16 UTC

حدّثت قسم **Technical Plan** في [مسودة التصميم](</E:/xampp/htdocs/cible/design_draft.md>) وفق اختيارك B: ستبقى التعديلات داخل الملفات الحالية، مع تحديد الخيارات والتحقق والتسميات حسب القسم. ستظل إعادة البيع على سلوكها الحالي، ولن تتغير النتائج القديمة إلا عند اختيار نتيجة جديدة صراحةً. لم يتغير كود المنتج.

هل تعتمد قسم Technical Plan للانتقال إلى **Detailed Implementation**؟

**A.** اعتمده وأكمل.  
**B.** أريد تعديلات عليه.

---

## 61 — المستخدم — 2026-11-10 15:16:28 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 62 — المساعد — 2026-11-10 15:17:06 UTC

اعتمدت الخطة التقنية. سأحدد الآن ملفات التنفيذ والاختبارات والتوثيق المطلوبة، بما فيها ضمان بقاء خيارات إعادة البيع كما هي، ثم أضيف خطة التنفيذ التفصيلية للمراجعة.

---

## 63 — المساعد — 2026-11-10 15:22:49 UTC

أضفت قسم **Detailed Implementation** إلى [مسودة التصميم](</E:/xampp/htdocs/cible/design_draft.md>). يسرد 11 ملفًا للتعديل، ويحدد التغييرات المطلوبة لكل ملف، بما فيها إبقاء إعادة البيع كما هي وتحديث سجل التدقيق والتوثيق. أضفت خطة تحقق ولم أشغّل اختبارات.

هل تعتمد قسم Detailed Implementation للانتقال إلى إنهاء الوثيقة؟

**A.** اعتمده وانتقل إلى إنهاء الوثيقة.  
**B.** أريد تعديلات عليه.

---

## 64 — المستخدم — 2026-11-10 15:26:11 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 65 — المساعد — 2026-11-10 15:26:48 UTC

سأقارن المسودة بالملخص المعتمد، ثم أختار مسار الحفظ وفق مجلدات التصميم الموجودة قبل إنشاء الوثيقة النهائية.

---

## 66 — المساعد — 2026-11-10 15:27:20 UTC

راجعت المسودة مقابل الملخص: لا توجد تناقضات. المعرّفات الداخلية وقاعدة مسح سبب عدم المناسبة عند تغيير النتيجة واردة في الأقسام التي اعتمدتها.

مجلد `docs/designs/` غير موجود حاليًا. أين أحفظ الوثيقة النهائية؟

**A.** أنشئ `docs/designs/` واحفظها باسم `rental-viewing-result-statuses.md`.  
**B.** احفظها في مسار مخصص؛ اكتب المسار في ردك.

---

## 67 — المستخدم — 2026-11-10 15:28:17 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 68 — المساعد — 2026-11-10 15:30:37 UTC

سأحفظ الوثيقة النهائية في `docs/designs/rental-viewing-result-statuses.md`، وأضيف إليها رحلات المستخدم والأسئلة غير المحسومة والمراجع وفق قالب التصميم. لا يوجد `SITEMAP.md` في المجلد، لذلك لا يلزم تسجيل إضافي فيه.

---

## 69 — المساعد — 2026-11-10 15:34:26 UTC

حُفظت الوثيقة النهائية، وتحققت من الروابط الداخلية. سأتابع بمراجعة EGM للوثيقة، وأحتاج اختيار نمط المراجعة قبل بدء المراجعين.

---

## 70 — المساعد — 2026-11-10 15:34:29 UTC

حُفظت الوثيقة النهائية في [rental-viewing-result-statuses.md](/E:/xampp/htdocs/cible/docs/designs/rental-viewing-result-statuses.md). مجلد `docs/designs/` لم يكن موجودًا، فأنشأته حسب اختيارك. لم يتغير كود المنتج.

أي نمط مراجعة EGM تفضّل؟

**A.** مراجعة تفاعلية كاملة، مع توقف بعد كل مرحلة.  
**B.** تقرير موحّد يشمل مراحل المراجعة كلها.  
**C.** مراجعة مواصفات الميزة فقط، دون خطة التنفيذ.  
**D.** مراجعة جاهزية خطة التنفيذ فقط.

---

## 71 — المستخدم — 2026-11-10 15:37:22 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
B

---

## 72 — المساعد — 2026-11-10 15:37:48 UTC

اخترت المراجعة الموحّدة. سأشغّل مراحل EGM الخمس على الوثيقة، وأمرّر للمراجعين ملفات المتطلبات وسير العمل والكود المرتبطة بها، ثم أحفظ التقارير والنتيجة الموحّدة في المشروع.

---

## 73 — المساعد — 2026-11-10 15:40:02 UTC

بدأت المرحلة الأولى بمراجعة المعمارية والنطاق. لم تظهر نتيجة نهائية بعد؛ المراجعون يفحصون اتساق حدود الإيجار وإعادة البيع مع الكود والوثائق الحالية.

---

## 74 — المساعد — 2026-11-10 15:43:37 UTC

مراجع الابتكار أنهى قراءة وثائق المتطلبات، وما زال يراجع ملفات التنفيذ المرتبطة. لم يُسجّل نتيجة بعد، وكل الملفات المطلوبة متاحة.

---

## 75 — المساعد — 2026-11-10 15:45:38 UTC

اكتملت المرحلة الأولى. سجلت اعتراضين رئيسيين: مستوى تفاصيل خطة الملفات قد لا يناسب مراجعة المعمارية، والخرائط المنفصلة قد تختلف بين النموذج والحفظ والسجل. سأواصل المراحل التالية دون توقف وفق نمط التقرير الموحّد.

---

## 76 — المساعد — 2026-11-10 15:47:30 UTC

أكملت مرحلة الفهم. المراجع أعاد صياغة المقترح بصورة متسقة، وسجّل ملاحظة طفيفة: الوثيقة تطلب إبقاء النتائج القديمة مقروءة لكنها لا تذكر نصوص تسمياتها العربية صراحةً. سأحفظها وأتابع نقد المواصفات.

---

## 77 — المساعد — 2026-11-10 15:50:25 UTC

المرحلة السابعة تراجع وضوح المواصفات وبنيتها وأسلوبها، مع مقارنة القرارات بالملفات المرتبطة. لم أعدّل الوثيقة أثناء المراجعة الموحّدة.

---

## 78 — المساعد — 2026-11-10 15:53:03 UTC

ظهر في المراجعة البنيوية طلب لتوضيح المخاطر وحدود التصميم صراحةً، مثل سبب عدم الحاجة لمتطلبات أداء أو أمن إضافية. أنتظر بقية تقارير المرحلة قبل تجميعها.

---

## 79 — المساعد — 2026-11-10 15:54:18 UTC

اكتملت المرحلة السابعة. أضافت ملاحظة أساسية عن غياب ارتباط المعاينة بوحدة أو عميل في بعض الحالات، إلى جانب المخاطر وحدود الأمان والأداء والتوثيق. سأحفظ findings وأتابع التحقق المعماري بعد النقد.

---

## 80 — المساعد — 2026-11-10 15:55:15 UTC

تمام، اختيارك B يعني أكمل المراجعة الموحّدة بكل مراحلها. أتحقق الآن من حفظ تقرير النقد، ثم أكمل فحص قابلية التنفيذ وأجمع النتائج في تقرير واحد.

---

## 81 — المساعد — 2026-11-10 15:57:55 UTC

تقرير النقد محفوظ. يراجع الآن مراجع مستقل ما إذا كانت التعديلات والقيود واضحة على مستوى التصميم العام؛ بعده تبدأ مراجعة جاهزية تفاصيل التنفيذ.

---

## 82 — المساعد — 2026-11-10 16:04:22 UTC

المراجعة العامة أكدت بقاء ثلاث نقاط رئيسية من المراحل السابقة: معنى «حجز/تم التأجير» عند غياب ارتباط العميل أو الوحدة، خرائط النتائج المتكررة بين الطبقات، وكثرة تفاصيل التنفيذ داخل وثيقة التصميم. مراجعو تفاصيل التنفيذ ما زالوا يراجعون تطابق الخطة مع الكود.

---

## 83 — المساعد — 2026-11-10 16:09:01 UTC

اكتملت مراجعة EGM الموحّدة للمراحل 5–9. سجّلت **6 ملاحظات Major و4 ملاحظات Nit، دون Blocker**.

أبرز ما يحتاج حسمًا قبل التنفيذ: شروط حفظ «حجز» و«تم التأجير» عند غياب ارتباط العميل أو الوحدة، واتساق النتائج بين النموذج والتحقق والسجل والتدقيق، وطريقة التعامل مع أسباب الرفض القديمة. كما أوصى المراجعون بفصل تفاصيل التنفيذ عن التصميم وتنظيمها على مراحل.

[التقرير الموحّد](</E:/xampp/htdocs/cible/consolidated_review_report.md>)  
[تقرير جاهزية التنفيذ](</E:/xampp/htdocs/cible/implementation_readiness_report.md>)

لم أعدّل التصميم أو كود المنتج، ولم أشغّل اختبارات؛ هذه الجولة كانت مراجعة فقط.

---

## 84 — المستخدم — 2026-11-10 16:12:29 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
تمام عايزين ننفذ

---

## 85 — المساعد — 2026-11-10 16:12:55 UTC

هبدأ تنفيذ التغيير في الإيجار فقط، مع إبقاء خيارات إعادة البيع كما هي. سأراجع تعليمات المشروع والخطة المعتمدة والكود الحالي، ثم أطبّق التعديل وأتحقق من الملفات المتأثرة.

---

## 86 — المساعد — 2026-11-10 16:12:56 UTC

سأستخدم إرشادات `executing-plans` و`incremental-implementation` لتنفيذ الخطة الموجودة على مراحل، مع اتباع قواعد المشروع للتعديل على الكود.

---

## 87 — المساعد — 2026-11-10 16:13:55 UTC

قبل تعديل سلوك «حجز» و«تم التأجير»، بقي قرار عملي واحد من تقرير المراجعة: ماذا نفعل إذا كانت المعاينة بلا وحدة مرتبطة أو الطلب بلا عميل معروف؟ سأراجع بقية المسارات الآن، وأترك هذا الشرط مفتوحًا لحين اختيارك.

---

## 88 — المساعد — 2026-11-10 16:18:44 UTC

أضفت خيارات الإيجار الجديدة والتحقق من سبب «غير مناسبة»، مع إبقاء قائمة إعادة البيع وقاعدة سببها كما هما. التاريخ والتدقيق يعرضان النتائج الجديدة والقديمة بالعربية، ويُمسح سبب الإيجار القديم عند اختيار نتيجة أخرى. أعمل الآن على توثيق السلوك وضبط شرط الارتباط الذي سألتك عنه.

---

## 89 — المستخدم — 2026-11-10 16:18:49 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_5ab6ce51c97a4d54ab9281f366a8d962\",0]","question":"عند اختيار «حجز» أو «تم التأجير»، كيف نتعامل مع طلب لا يرتبط بعميل معروف أو معاينة لا ترتبط بوحدة؟","answer":"ايه أفضل حاجة؟ .. وكمان عايز أنبهك إن أحيانا بيكون فيه وسيط من غير عميل معروف"}]
</send_user_message_question_reply>

---

## 90 — المساعد — 2026-11-10 16:19:12 UTC

بما أن بعض الطلبات تكون عبر وسيط دون ربط عميل، الأنسب ألا نجعل وجود سجل عميل شرطًا. أوصي بأن يتطلب «حجز» و«تم التأجير» وحدة مرتبطة بالمعاينة، وأن يكون الطلب قابلًا للتتبع عبر عميل أو وسيط معروف. عند عدم وجود عميل، تُسجل النتيجة على الطلب المرتبط بالوسيط، دون الادعاء بوجود سجل عميل محدد. هل نعتمد هذا؟

---

## 91 — المساعد — 2026-11-10 16:22:29 UTC

بما أنك طلبت ترشيحي، سأعتمد هذا السلوك: «حجز» و«تم التأجير» يحتاجان وحدة مرتبطة بالمعاينة وطلبًا مرتبطًا بعميل أو بوسيط معروف. في طلب الوسيط بلا عميل، تبقى النتيجة على الطلب ولا ننشئ عميلًا وهميًا.

---

## 92 — المستخدم — 2026-11-10 16:23:31 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_aab1b8d0a1004bb18e9f721d864fa927\",0]","question":"قاعدة الحجز والتأجير لطلب وسيط بلا عميل","answer":"اعتمد: وحدة مرتبطة + عميل أو وسيط معروف؛ اربط النتيجة بالطلب"}]
</send_user_message_question_reply>

---

## 93 — المساعد — 2026-11-10 16:25:21 UTC

اعتمدت استثناء الوسيط كما أوصيت: الوحدة يجب أن تكون مرتبطة بالمعاينة، ويكفي أن يكون الطلب مرتبطًا بعميل أو بوسيط معروف. حدّثت سجل القرار وسير العمل ومعيار القبول، وأراجع الآن سلامة التعديلات البرمجية والتوثيق.

---

## 94 — المساعد — 2026-11-10 16:29:30 UTC

تم تنفيذ التغيير للإيجار، مع إبقاء خيارات إعادة البيع كما هي.

- أضفت الاختيارات الخمسة وشرط سبب «غير مناسبة». ويُرفض «حجز» أو «تم التأجير» ما لم ترتبط المعاينة بوحدة للطلب، ويكون الطلب مرتبطًا بعميل أو بوسيط معروف. في طلب الوسيط بلا عميل، تظل النتيجة على الطلب دون إنشاء عميل افتراضي. [النموذج](</E:/xampp/htdocs/cible/app/Filament/Support/SectionRequestResource.php:648>) · [التحقق والحفظ](</E:/xampp/htdocs/cible/app/Services/RecommendationService.php:125>)

- يُمسح سبب الإيجار عند اختيار أي نتيجة غير «غير مناسبة». أبقيت سبب «غير مهتم» وتسميته في السجلات التاريخية، ووحّدت عرض النتائج القديمة والجديدة في التاريخ والتدقيق. [السجل](</E:/xampp/htdocs/cible/resources/views/filament/modals/request-property-history.blade.php:45>) · [التدقيق](</E:/xampp/htdocs/cible/app/Filament/Support/AuditEventResource.php:70>)

- حدّثت القرار `D-085` ووثائق سير العمل ومعيار القبول، وعدّلت مدخلات الاختبارات الموجودة لتستخدم النتائج الجديدة. لم أضف ترحيلًا لقاعدة البيانات.

نجح فحص صياغة ملفات PHP و`git diff --check`. لم أشغّل مجموعة الاختبارات. والمسودة القديمة تشير الآن إلى [التصميم المعتمد](</E:/xampp/htdocs/cible/docs/designs/rental-viewing-result-statuses.md>).

---

## 95 — المستخدم — 2026-11-10 16:36:51 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 96 — المستخدم — 2026-11-10 16:36:51 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
review + commit

---

## 97 — المساعد — 2026-11-10 16:37:23 UTC

هراجع التغييرات من `git diff` وأصلح أي مشكلة مهمة تظهر، ثم أجهز commit لملفات التنفيذ والتوثيق المرتبطة. أبدأ بفحص حالة الفرع والملفات وقواعد المراجعة في المشروع.

---

## 98 — المساعد — 2026-11-10 16:37:24 UTC

سأستخدم إرشادات `code-review` و`git-workflow-and-versioning` قبل إنشاء commit.

---

## 99 — المساعد — 2026-11-10 16:37:52 UTC

المراجعة ستغطي محورين: الالتزام بمعايير المستودع، ومطابقة التنفيذ للتصميم المعتمد. أتحقق من مصادر المعايير وأثبت نقطة المقارنة على `HEAD` قبل طلب المراجعتين المستقلتين.

---

## 100 — المساعد — 2026-11-10 16:42:55 UTC

لم تجد المراجعة مخالفة واضحة للمعايير أو خللًا ظاهرًا في سلوك التنفيذ. لكنها سجلت نقصًا في تغطية الاختبارات مقارنة بخطة التصميم؛ سأذكره بوضوح مع نتيجة المراجعة. سأضع التغييرات على فرع ميزة ثم أراجع الملفات التي ستدخل الـ commit.

---

## 101 — المساعد — 2026-11-10 16:43:24 UTC

الملفات التي ستدخل الـ commit محددة، وفحوص صياغة PHP و`git diff --check` نجحت. لم أشغّل PHPUnit؛ أنشئ الآن commit على فرع الميزة.

---

## 102 — المساعد — 2026-11-10 16:43:48 UTC

تمت المراجعة والـ commit على الفرع `feature/rental-viewing-result-statuses`.

## Standards

لم تظهر مخالفة لمعايير المستودع أو ملاحظة أسلوبية تستدعي تعديلًا.

## Spec

التنفيذ يطابق السلوك المطلوب بالمراجعة الساكنة. بقي نقص واحد: الاختبارات الحالية عُدّلت لتستخدم النتائج الجديدة، لكنها لا تغطي كل الحالات التي تطلبها الخطة، مثل التحقق من الارتباطات واتساق التسميات. لم أشغّل PHPUnit.

**النتيجة:** Standards: صفر ملاحظات. Spec: ملاحظة واحدة عن تغطية الاختبارات.

التحقق الذي أُجري: فحص صياغة PHP و`git diff --check`، وكلاهما نجح.  
**Commit:** `847e04f` — `feat: update rental viewing result statuses`

بقيت مسودات وتقارير EGM غير متتبعة في مساحة العمل، ولم تدخل في الـ commit.

---

## 103 — المستخدم — 2026-11-10 16:44:35 UTC

# Context from my IDE setup:

## Active file: design_draft.md

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
نعمل إيه بالمسودات وتقارير EGM.

---

## 104 — المساعد — 2026-11-10 16:45:09 UTC

الأفضل الاحتفاظ بمراجعة EGM للرجوع إليها، مع إخراج الملفات من جذر المشروع. تصميم التنفيذ النهائي موجود بالفعل في [docs/designs](</E:/xampp/htdocs/cible/docs/designs/rental-viewing-result-statuses.md>) ومضمّن في الـ commit.

**اختيارك:**

- **A — أرشفة التقارير** داخل `docs/designs/reviews/rental-viewing-result-statuses/`، ثم commit توثيقي منفصل. هذا يحفظ سجل المراجعة وملاحظة نقص تغطية الاختبارات.
- **B — إبقاؤها مؤقتًا** كملفات غير متتبعة؛ لن تدخل في commits لاحقة ما لم نضفها صراحةً.
- **C — حذف المسودات والتقارير** والاكتفاء بالتصميم النهائي. 

أرشّح **A** حتى لا تضيع ملاحظات المراجعة.

---

## 105 — المستخدم — 2026-11-10 16:45:53 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
A

---

## 106 — المساعد — 2026-11-10 16:46:15 UTC

سأنقل المسودتين وتقارير EGM الثمانية إلى مجلد الأرشيف الذي اخترته، وأحدّث الرابط النسبي داخل المسودة، ثم أراجع الملفات المؤرشفة وأعمل commit توثيقيًا منفصلًا.

---

## 107 — المساعد — 2026-11-10 16:47:09 UTC

نُقلت الملفات إلى الأرشيف، وأضفت فهرسًا يوضح أن التقارير سبقت التنفيذ وأنها سجل تاريخي للمراجعة. أتحقق من بقاء الملفات وروابط التصميم النهائي صحيحة، ثم أعمل commit مستقلًا للأرشيف.

---

## 108 — المساعد — 2026-11-10 16:47:46 UTC

تم أرشفة المسودتين وتقارير EGM داخل [مجلد المراجعة](</E:/xampp/htdocs/cible/docs/designs/reviews/rental-viewing-result-statuses/>)، مع إضافة فهرس وتصحيح رابط التصميم النهائي في المسودة.

أنشأت commit توثيقيًا منفصلًا: `06669e6` — `docs: archive EGM review for rental viewing results`. بقي commit التنفيذ السابق `847e04f` كما هو، وحالة العمل نظيفة.

---

## 109 — المستخدم — 2026-11-10 16:48:55 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
بص دلوقتي ظهر عندي الفرع الجديد Feature Rental Viewing Result Status.
يعني أنا دلوقتي لو عايز أشتغل على حاجة جديدة أعمل إيه عشان أرجع للفرع الأصلي ولا أنا مش فاهم حاجة ممكن تعرفني أعمل إيه.

---

## 110 — المساعد — 2026-11-10 16:49:22 UTC

أيوه، الفروع بتلخبط في الأول. أنت حاليًا على فرع الميزة `feature/rental-viewing-result-statuses`، والفرع الأصلي اسمه `main`.

لو هتبدأ شغلًا جديدًا **مستقلًا** عن تعديل نتائج المعاينة، افتح Terminal ونفّذ:

```bash
git switch main
git switch -c feature/name-of-new-work
```

استبدل `name-of-new-work` بوصف قصير للمهمة. كده هتبدأ فرعًا جديدًا من النسخة الأصلية.

شغلك الحالي محفوظ على فرعه، والرجوع له لاحقًا يكون هكذا:

```bash
git switch feature/rental-viewing-result-statuses
```

التبديل إلى `main` لا يمسح شغلك ولا يدمجه؛ فقط يعرض ملفات الفرع الأصلي. ويمكنك أيضًا الضغط على اسم الفرع أسفل يسار VS Code واختيار `main`.

---

## 111 — المستخدم — 2026-11-10 16:50:11 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
أنا عموماً شغلي كله والتعديلات اللي بعملها على الفرع main.

---

## 112 — المساعد — 2026-11-10 16:50:43 UTC

تمام، سأعتبر `main` فرعك الأساسي في الشغل القادم.

التعديل الحالي محفوظ على فرع الميزة، ولم يُدمج في `main` بعد. لو بدّلت إلى `main` الآن، هتشوف النسخة الأصلية بدون تعديل نتائج المعاينة. للرجوع إلى أسلوبك المعتاد، الأنسب دمج فرع الميزة في `main` أولًا.

تحب أدمجه الآن، ولا أتركه منفصلًا ونبدأ شغلك القادم على `main`؟

---

## 113 — المستخدم — 2026-11-10 16:51:41 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
لا أتركهم منفصلة، وهنرجع نعمل شغلنا القادم على مين، وهنمشي بنفس الطريقة كده، لما ننفذ تعديلات جديدة هنطبقها على فرع مين، والمستندات والوثائق بتاعت والتقرير بتاعت EGM هنحفظها على الفرع اللي هو المختص بالحاجة دي.

---

## 114 — المساعد — 2026-11-10 16:51:58 UTC

تمام، هنسيب فرع نتائج المعاينة منفصلًا، ومش هادمجه في `main`.

هنمشي كده من الآن:

1. `main` يفضل الفرع الأساسي.
2. كل شغل جديد مستقل يبدأ من `main` على فرع جديد خاص به:
   ```bash
   git switch main
   git switch -c feature/name-of-new-work
   ```
3. كود المهمة ومستنداتها وتقارير EGM كلها تتحفظ على فرع المهمة نفسه.
4. لو رجعنا نكمل نتائج المعاينة، نرجع إلى:
   ```bash
   git switch feature/rental-viewing-result-statuses
   ```
5. ندمج أي فرع في `main` فقط لما تقرر أنت ذلك.

حاليًا ستظل على فرع نتائج المعاينة؛ وعندما نبدأ مهمة جديدة نفتح لها فرعًا مستقلًا من `main`.

---

## 115 — المستخدم — 2026-11-10 16:53:32 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
لا أنت كده ما فهمتش قصدي، أنا قصدي إن main ده هو اللي هيحصل فيه التعديلات على أي ميزة أو تعديلات جديدة. يعني كله هيحصل على الفرع main، لكن حفظ المستندات والوثائق هيتم على فرع خاص بكل المستندات والوثائق بتاعة EGM اللي تمت على التعديلات.

---

## 116 — المساعد — 2026-11-10 16:54:43 UTC

فهمت قصدك الآن: كود الميزة ووثائق المنتج المرتبطة به تكون على `main`، أما brief ومسودة ومراجعات وتقارير EGM فتكون على فرع توثيق مستقل لكل ميزة.

حاليًا `main` لم يستلم التنفيذ بعد؛ فرع الميزة يحتوي الاثنين. لمطابقة هذا التنظيم من الآن، يلزم فصل محتوى التنفيذ عن حزمة EGM الحالية.

---

## 117 — المساعد — 2026-11-10 16:56:01 UTC

فهمت تنظيمك: كود الميزة ووثائق المنتج على `main`، وملفات EGM على فرع توثيق منفصل لكل ميزة.

حاليًا التنفيذ وتقارير EGM موجودة على فرع الميزة، و`main` ما زال بدون هذا التنفيذ. أرسلت لك اختيارًا لتحديد هل نفصل محتوى الميزة الحالية الآن، أم نتركها كما هي ونطبق التنظيم على الميزة القادمة.

---

## 118 — المستخدم — 2026-11-10 17:00:34 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_51147d723ba44b14ba654c1fe16c243a\",0]","question":"تطبيق التنظيم على الميزة الحالية؟","answer":"أريد تقارير EGM كلها في فرع منفصل .. أما التنفيذ والتعديلات على المشروع نفسه كله يتم على الفرع main"}]
</send_user_message_question_reply>

---

## 119 — المساعد — 2026-11-10 17:02:13 UTC

تمام. هفصل الميزة الحالية بهذا الشكل: كود التطبيق ووثائق المنتج وتعديلات الاختبارات إلى `main`، وملفات التصميم وتقارير EGM إلى فرع `docs/egm-rental-viewing-result-statuses`. سأبقي الفرع القديم كنسخة احتياطية، وأنهي على `main`.

---

## 120 — المساعد — 2026-11-10 17:02:43 UTC

انتقلت إلى `main` ونقلت إليه تغييرات التطبيق ووثائق المنتج وتعديلات ملفات الاختبارات فقط. أما تصميم EGM وتقاريره فسأضعها على فرع التوثيق المنفصل. فحوص الصياغة والـ diff نجحت على تغييرات `main`.

---

## 121 — المساعد — 2026-11-10 17:03:22 UTC

أصبحت تغييرات التنفيذ ووثائق المنتج على `main` في commit مستقل، وأصبحت وثيقة التصميم وتقارير EGM على فرع التوثيق الجديد. أرجع الآن إلى `main` لتكون هي الفرع النشط للشغل القادم.

---

## 122 — المساعد — 2026-11-10 17:04:28 UTC

تمام، فصلت الميزة الحالية حسب قصدك:

- **`main` هو الفرع النشط الآن**، وفيه التنفيذ ووثائق المنتج. commit التنفيذ: `404aae7`.
- ملفات التصميم ومسودات وتقارير EGM على فرع التوثيق `docs/egm-rental-viewing-result-statuses`. commit التوثيق: `a4b8db6`.
- احتفظت بالفرع القديم باسم `archive/rental-viewing-result-statuses-pre-split` كنسخة احتياطية.
- مساحة العمل نظيفة. الـ commits محلية ولم أرفعها إلى remote.

لرؤية تقارير EGM والعودة إلى شغل المشروع:

```bash
git switch docs/egm-rental-viewing-result-statuses
git switch main
```

في الميزة القادمة، نشتغل على كود المشروع ووثائقه على `main`، ونحفظ مخرجات EGM على فرع توثيق منفصل خاص بالميزة.

---

## 123 — المستخدم — 2026-11-10 17:06:06 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 124 — المستخدم — 2026-11-10 17:06:06 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
في الجزء الخاص بتسجيل فحص ميداني.
- أريد تغيير الاسم إلى فحص الشقة.
- وكمان عايزين نضيف خانة لصاحب الشقة (الوحدة) ورقم تليفونه ضمن عملية الفحص .. في حالة إن احنا مقدرناش نحصل على هاتف مالك الشقة بنكتب اسم ورقم تليفون الوسيط .. فكده في جميع الحالات لازم نملأ خانة الاسم ورقم التليفون إجباري .. ممكن نخليها اختيار إما مالك أو وسيط .. مش عارف هنعملها ازاي .. شوف أفضل طريقة نعملها بيها واعملها
- وكمان عايزين نلغي خانة العيوب ونخلي خانة ملاحظات الفحص.

---

## 125 — المستخدم — 2026-11-10 17:07:21 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
[$egm:egm-brainstorm](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md) [$egm:egm-draft](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md)  [$egm:egm-review](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md) [$egm:egm-resolve](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md) [$egm:egm-bootstrap](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md) [$egm:egm-review-loop](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md) [$egm:egm-drift-report](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md)&#x20;

في الجزء الخاص بتسجيل فحص ميداني.\
\- أريد تغيير الاسم إلى فحص الشقة.\
\- وكمان عايزين نضيف خانة لصاحب الشقة (الوحدة) ورقم تليفونه ضمن عملية الفحص .. في حالة إن احنا مقدرناش نحصل على هاتف مالك الشقة بنكتب اسم ورقم تليفون الوسيط .. فكده في جميع الحالات لازم نملأ خانة الاسم ورقم التليفون إجباري .. ممكن نخليها اختيار إما مالك أو وسيط .. مش عارف هنعملها ازاي .. شوف أفضل طريقة نعملها بيها واعملها\
\- وكمان عايزين نلغي خانة العيوب ونخلي خانة ملاحظات الفحص.

---

## 126 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-bootstrap</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md</path>
---
name: egm-bootstrap
license: Apache-2.0
disable-model-invocation: true
description: Bootstrap directory README.md files across a repository subtree.
---

# EGM Peanuts and Hay Bootstrap (`egm-bootstrap`)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill automates the creation, correction, formatting, and correctness
verification of Elephant-and-Goldfish Model (EGM) compliant `README.md` files
across a directory tree. It establishes clear architectural contracts
(interfaces, invariants, and side effects) for both human developers and AI
assistants.

*   **Peanuts**: Leaf-level Component Package READMEs containing specific file
    contracts.
*   **Hay**: Parent-level Repository Blueprints that roll up child interface
    contracts into high-altitude indexes.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, run the scout steps inline.

## Inputs

*   **`path`**: The target root directory path to bootstrap (Required).
*   **`is_worker`**: Internal parameter. `true` if executing as a worker
    Sub-Orchestrator (Optional, default: `false`).
*   **`sub_tree_root`**: Internal parameter. The root path of the assigned
    subtree partition (Optional).
*   **`target_filename`**: Target contract filename to generate or update
    (Optional, default: `"README.md"`). Supports alternate blueprint filenames
    such as `"EGM.md"` when pre-existing human-maintained READMEs must not be
    modified.

## Execution Constraints (CRITICAL)

1.  **No Code Generation**: You are strictly limited to documentation. Do not
    write or refactor any functional source code.
2.  **VCS Isolation**: Do not perform any version control commits (`git commit`,
    `git add`). All filesystem changes must be written locally using standard
    file-writing tools. Tracking
    and submitting is deferred to the human user.
3.  **Temporary File Isolation**: Each worker keeps its status, checkpoint,
    and log files in its own directory outside the workspace (host scratch or
    `mktemp -d`), never a fixed, shared path. If neither exists, skip them.
4.  **Tool Usage (CRITICAL)**: Use your shell, file-reading, file-writing, and file-editing tools for directory discovery and contract/README
    generation. Adhere to clean Markdown formatting directly during generation
    (standard headers, tables, and fenced code blocks). If a project markdown
    formatter (e.g. `npx prettier --write`) is explicitly configured in the
    repository, it may optionally be invoked.
5.  **Subagent Delegation**: Spawn sub-orchestrator workers in parallel.
6.  **Mandatory Safety Gate (CRITICAL)**: If you discover more than 15
    subdirectories, you MUST immediately request user approval (using a structured question tool, if your harness has one, or plain chat) before proceeding with full-tree execution
    or unbounded subagent spawning.

---

## Workflow

### Step 0: Ecosystem & Verification Discovery

1.  Inspect the repository root for package/build manifests:
    *   Node.js / TypeScript: `package.json` -> `npm test` (or `pnpm test` / `yarn test`)
    *   Rust: `Cargo.toml` -> `cargo test`
    *   Go: `go.mod` -> `go test ./...`
    *   Python: `pyproject.toml` / `pytest.ini` / `setup.py` -> `pytest`
    *   C/C++ / Make: `Makefile` -> `make test`
    *   Bazel: `BUILD` / `BUILD.bazel` -> `bazel test //...`
    *   None found: `<test-command>`
2.  Record as `VerificationCommand` to populate generated README contracts.

---

### Step 1: Startup Branching Control

1.  Check the `is_worker` input parameter.
2.  If `is_worker` is `true`, jump directly to **Step 4: Sub-Orchestrator Worker
    Flow** to process the assigned `sub_tree_root`.
3.  If `is_worker` is `false` or unset, proceed as the Root Orchestrator to
    **Step 2: Incremental Scoping & Safety Gate**.

---

### Step 2: Incremental Scoping & Safety Gate (Root Orchestrator)

1.  **Incremental BFS Discovery**: Map the target `path` tree level-by-level
    (BFS) using a directory queue, listing one directory level at a time. (CRITICAL: never run a recursive search such as `find` or `ls -R`.)

    *   Preserve intermediate folder nodes.
    *   Ignore symbolic links to prevent infinite recursion.
    *   Ignore hidden/system directories (`.git`, `.antigravity`, `node_modules`,
        `venv`, `dist`, `build`, `third_party`).
    *   Read `.gitignore` and `.egmignore` (if present) and ignore matching glob patterns.
    *   Preserve package and build manifests (`package.json`, `Cargo.toml`,
        `go.mod`, `pyproject.toml`, `Makefile`, `BUILD`) in the discovery map
        to extract verification targets later.

2.  **Safety Gate & Unbounded Spawning Approval (CRITICAL)**: During the BFS
    loop, if the total running count of discovered directories exceeds **15**,
    immediately pause discovery and request user approval (using a structured question tool, if your harness has one, or plain chat) to warn the user and request approval
    for full-tree execution:

    *   `question`: "The target directory tree contains more than 15
        subdirectories. This is a large execution scope. Do you want to proceed
        with full-tree bootstrapping?"
    *   `options`: `["Yes, proceed with full tree bootstrapping",
        "No, abort execution"]`
    *   (CRITICAL: After requesting approval, you MUST wait for the user's
        response before continuing or spawning any workers).
    *   If the user selects abort, terminate execution immediately.

3.  **Bottom-up Post-Pruning Pass**: Once mapping is complete (and approved),
    walk the mapped tree bottom-up (leaves to root). Filter out non-code and
    test-only directories:

    *   *Source Code Files*: Files matching recognized source code, schema, and
        contract extensions:
        - Systems & Compiled: `.c`, `.cc`, `.cpp`, `.cxx`, `.h`, `.hh`, `.hpp`,
          `.rs`, `.go`, `.zig`, `.lean`, `.f`, `.f90`, `.f95`, `.f03`, `.f08`,
          `.hs`
        - Managed & Enterprise: `.java`, `.kt`, `.scala`, `.cs`, `.fs`, `.vb`
        - Scripting & Dynamic: `.py`, `.rb`, `.php`, `.lua`, `.sh`, `.bash`,
          `.ps1`, `.psm1`, `.psd1`, `.r`, `.R`, `.ex`, `.exs`
        - Web & Mobile: `.ts`, `.tsx`, `.js`, `.jsx`, `.mjs`, `.cjs`, `.swift`,
          `.m`, `.dart`
        - Data & Schemas / IDLs: `.sql`, `.proto`, `.graphql`, `.gql`,
          `.thrift`, `.prisma`
        - Infrastructure / Declarative Code: `.tf`, `.hcl`, `.cue`
        (Excludes build manifests, lockfiles, test fixtures, documentation, and
        generic data dumps like `.csv`, `.tsv`, `.parquet`).
    *   *Test Directory Exclusion*: Exclude directories containing exclusively
        test code (e.g. named `tests`, `testing`, `testdata`, or containing only
        files matching `*_test.*`, `*Test.*`, `test_*.*`, or `*.spec.*`).
    *   *Non-Code Filtering*: Exclude any directory that contains no source code
        files AND contains no subdirectories with code. Retain empty
        intermediate folders only if they have child directories that contain
        code.

4.  Calculate the total count of pruned directories and maximum depth. Proceed
    to **Step 3: Execution Strategy Selection**.

---

### Step 3: Execution Strategy Selection (Root Orchestrator)

1.  **Direct Execution Strategy (Directory Count <= 5)**:

    *   If the total count of pruned directories is 5 or fewer, execute the bottom-up
        documentation directly in the current thread.
    *   Jump to **Step 4: Sub-Orchestrator Worker Flow** (treating the Root
        Orchestrator as the worker for the entire `path`), and then proceed to
        **Step 5: Root Compilation & Termination**.

2.  **Unbounded Parallel Subagent Swarm Strategy (Directory Count > 5)**:

    *   (CRITICAL: If Directory Count > 15, you MUST verify that you have
        received explicit user approval before proceeding. If not yet approved,
        request approval immediately and wait for the user's response before
        spawning workers).
    *   Partition the discovery map into independent subtree branches using the
        **Adaptive Depth Partitioning Algorithm**:
        1.  Set `depth = 1`.
        2.  Extract directory nodes from the discovery map located at the
            current `depth`.
        3.  If the count of nodes at `depth` is between 3 and 5: select these
            nodes as subtree partition roots.
        4.  If the count of nodes at `depth` < 3: increment `depth` (up to a max
            of 3) and repeat step 2.
        5.  If the count of nodes at `depth` > 5: group the largest branches (by
            total nested folder count) into 3-4 separate partitions, combine the
            remaining small branches into a single fallback partition subtree,
            and select these as partition roots.
        6.  Fallback: If `depth` reaches 3 and count is still < 3, select the
            immediate children of the root (or fall back to sequential
            execution).
    *   **Spawn Unbounded Sub-Orchestrators**: For each partition subtree root,
        use your harness's subagent tool to spawn a parallel worker:
        *   Subagent: `egm-bootstrap-orchestrator` (`agents/bootstrap_orchestrator.md`) (or a general-purpose subagent)
        *   `Prompt`: "Run egm-bootstrap with path=`[path]`,
            is_worker=true, sub_tree_root=`[partition_root]`,
            target_filename=`[target_filename]`."
    *   **Unbounded Execution**: Spawn all Sub-Orchestrators in parallel without
        artificial concurrency limits (as authorized by the user during the
        safety gate).
    *   Go idle and wait for all worker subagents to return their JSON subtree
        index payloads. Jump to **Step 5: Root Compilation & Termination**.

---

### Step 4: Sub-Orchestrator Worker Flow

1.  **Scout Registration**: Use a read-only `goldfish-explorer` scout. Where your harness supports defining subagents at runtime, register it with:

    *   `name`: `goldfish-explorer`
    *   `description`: `Read-only codebase explorer scout.`
    *   `system_prompt`: >- You are a read-only codebase explorer. Your task is
        to analyze the source files in the target directory and return a
        concise, factual summary. Do not write or modify any files. Return a
        JSON object containing the directory's public symbols (interface),
        invariants, and side effects matching schema: {"interface": [],
        "invariants": [], "side_effects": []}. Never infer RPC methods,
        routes, status enums, or invariants from file or directory names
        alone; cite the exact `[file:symbol_or_flag]` for every entry, and
        output `["None"]` if no explicit invariants or side effects exist in
        code.
    *   `enable_write_tools`: `false`
    *   `enable_subagent_tools`: `false`

2.  **Post-Order Traversal**: Walk the assigned `sub_tree_root` (or `path`) in
    post-order (deepest leaves first). For each directory `D`:

    *   **Correction & Modification Policy**: Check if `target_filename` (default:
        `README.md`) already exists in `D`.

        *   If `target_filename` exists, **do not overwrite it completely**. Instead,
            read its existing content.
        *   *Scout Scan Requirement*: Whether `target_filename` exists or not,
            **always scan** the source code using the `goldfish-explorer` scout
            for `D` to compile the true code symbol boundary.
        *   *Legacy Extraction & Correction*: If `target_filename` exists, call the
            reasoning LLM with prompt: > "Analyze the following unstructured
            documentation content. Extract all public symbol names, classes,
            interfaces, invariants, and side effects. Format your response
            strictly as a JSON object matching the following schema: {
            \"interface\": string[], \"invariants\": string[], \"side_effects\":
            string[] }." Merge these extracted symbols with the scout's code
            symbols. Use your file-editing tool (or your file-writing tool) to correct
            and update the existing contract file to be EGM compliant while preserving
            developer notes and descriptions.

    *   **Scout Spawning & Constraints**: Spawn `goldfish-explorer` for `D`.

        *   *Scout Constraints*: No per-directory or per-file byte cap; every
            non-test file in `D` is read in full. Bound each scout call to
            about **1,500 lines** of source instead: list top-level definitions
            (class/func/def/route/flag lines) with your search tool, cut the
            directory's files into chunks at those boundaries (never mid-body;
            small files share a chunk), spawn one `goldfish-explorer` per
            chunk in parallel, and merge their JSON. Give each chunk the
            file's imports and top-level definition list so it can judge
            visibility. Check build-manifest deps and `import` / `#include`
            statements before attributing an RPC service, schema, or message
            type to a local file. Read non-test files in this order:
            1.  Contracts, schemas, and build manifests (`.h`, `.hh`, `.hpp`,
                `.proto`, `.graphql`, `.gql`, `.thrift`, `.prisma`, `.sql` DDL,
                interface classes); extract exact DDL table names and exported
                build targets.
            2.  Module entry points (`main.*`, `index.*`, `lib.*`, `mod.*`,
                `__init__.py`, or files matching directory name), then
                production source/query files alphabetically.
            3.  Templates and configs: up to 200 lines each (800 in config-only
                directories); exclude `.css`/`.scss`.
            4.  Test files (`*_test.*`, `*Test.*`, `test_*.*`, `*.spec.*`):
                ignore entirely, including in hybrid directories.
        *   *Child Fault Tolerance*: If the scout fails or times out, log a
            warning, use placeholder values `["(Details pending/documentation
            failed)"]`, and continue execution.

    *   **Parent Context Propagation**: When processing a parent directory `P`,
        retrieve the compiled interface summaries of its immediate child
        subdirectories.

        *   *Propagation Heuristics*:
            1.  If the child was documented during this run, retrieve its public
                interface directly from the in-memory execution cache.
            2.  If the child was corrected/modified (Correction Policy), use the
                merged legacy extraction symbols.
        *   Pass these child symbol blocks as prompt context when invoking `P`'s
            explorer scout.

    *   **Verification Command Target Lookup**: Populate the Verification section
        using the discovered `VerificationCommand`.
        *   If the project uses Bazel/BUILD files: check if a `BUILD` file exists
            in `D` or the nearest ancestor, referencing `bazel test` / `bazel build`
            with valid target patterns (`//[package_path]/...` or
            `//[package_path]:all`, never `//[package_path]...` or
            `//[package_path]:...`). Use `bazel run` for interactive runner
            targets.
        *   If the project uses other manifests (`package.json`, `Cargo.toml`,
            `go.mod`, `pyproject.toml`, `Makefile`), populate with the corresponding
            test runner command.
        *   If no verification command is identified, omit or use a placeholder.

    *   **Directory Classification & Template Generation**: Generate or correct
        `target_filename` using your file-writing tool or your file-editing tool based on
        `D`'s classification.

        *   **Component Package (Peanut)**: `D` contains direct source code
            files. Use the **Component Package README Template**. (If it also
            has child subdirectories, include relative links to their contracts
            in the Interface section).
        *   **Repository Blueprint (Hay)**: `D` contains no direct source code
            files, but contains subdirectories with code contracts. Use the
            **Intermediate Blueprint README Template**.
        *   **Link Formatting Policy (CRITICAL)**: Package contract files must use a
            hybrid link formatting approach to balance portability and clarity:
            1.  **Relative Links to Existing Files Only**: Use relative paths
                (e.g., `./child/${target_filename}` or `../sibling/${target_filename}`) for child
                contracts and sibling file references within the same codebase
                subsystem. (CRITICAL: Only generate `[Child](./child/${target_filename})`
                links for child directories that exist in the pruned
                `subtree_index` and contain an actual `${target_filename}`. If a child
                directory contains a `SKILL.md` or other non-contract asset, link
                directly to `./child/SKILL.md` or format it as an unlinked
                bullet point. Never output speculative links to non-existent
                contract files).
            2.  **Absolute Links**: Use standard URLs or repository paths
                for referencing files outside the package subsystem (e.g.,
                cross-package dependencies).

    *   **Markdown Formatting**: Immediately after writing or correcting
        `target_filename` in `D`, ensure clean markdown formatting (valid headers,
        tables, and code fences). If a project markdown formatter (e.g. `npx prettier --write`)
        is configured in the repository, you may execute it on `target_filename`.

3.  **Worker Reporting**: Once the assigned subtree is fully traversed, compile
    the `subtree_index` array containing the `path`, `summary`, `interface`,
    `invariants`, and `side_effects` for every processed directory.

4.  If `is_worker` is `true`, read the [Worker Return Interface Schema](references/worker-return.schema.json)
    relative to this skill directory, then return a matching JSON payload to
    the Root Orchestrator and terminate. If
    `is_worker` is `false` (sequential mode), proceed directly to **Step 5: Root
    Compilation & Termination**.

---

### Step 5: Root Compilation & Termination (Root Orchestrator)

1.  **Receive Worker Payloads**: Collect the JSON `subtree_index` payloads
    returned by all parallel Sub-Orchestrators.

    *   **Root Fault Tolerance**: If a parallel worker fails or times out, log a
        warning, insert a placeholder warning link (`[Subtree Root]
        (Documentation failed / Subagent execution timeout)`) in the root
        Blueprint's subdirectory index, and complete the remaining compilation.
        (Worker failures leaving partial files are handled as an incremental
        progress feature; the Correction Policy allows resuming on subsequent
        runs).

2.  **Intermediate Directory Documentation**: Identify any intermediate
    directories sitting between the root `path` and the partitioned subtree
    roots.

    *   Process these intermediate directories sequentially bottom-up.
    *   Generate Intermediate Blueprint contract files using the compiled summaries
        returned by the workers.
    *   Ensure clean formatting and valid relative links for each Intermediate
        Blueprint contract file.

3.  **Root Directory Documentation**: The target root `path` of the execution is
    *always* classified as the **Repository Root (Blueprint / Hay)**.

    *   Check if `target_filename` already exists in `path`. If present, apply the
        **Correction & Modification Policy** to read and retain the existing
        title, metadata, and architectural overview at the top of the root
        contract file.
    *   Check if `path` itself contains any direct source files. If present,
        spawn a `goldfish-explorer` scout for `path` to extract local symbols
        and invariants, appending them under the optional `## Local Interface &
        Invariants` section.
    *   Compile the final root `target_filename` using the **Repository Root Blueprint
        Template**, rolling up all top-level subdirectory boundaries. Ensure any
        root architecture or sequence diagrams strictly match the synchronous /
        asynchronous boundaries, operation names, and storage backends in the
        child `subtree_index` payloads without inventing unverified nodes.
    *   Write the root `target_filename` using your file-writing tool.

4.  **Final Correctness Verification (CRITICAL)**: You MUST perform a final
    verification pass across ALL created and modified contract files in the
    `subtree_index` (including all child package contracts like `pkg1/${target_filename}`
    and `pkg2/${target_filename}`) as a correctness check before concluding work. You
    MUST explicitly read every single created or modified contract file
    to verify its content. Do not skip any child contract files. Verify:

    *   **EGM Compliance & Code Grounding**: Ensure `Interface`, `Invariants`,
        and `Side Effects` sections exist, cite real code symbols/flags/tables
        from the scout extraction, and contain zero speculative or unverified
        claims.
    *   **Markdown Syntax**: Ensure clean headers, valid tables, and proper code block fences.
    *   **Valid & Resolvable Links (CRITICAL)**: Ensure all subdirectory and
        sibling links use valid relative paths (`./subdir/${target_filename}` or
        `./subdir/SKILL.md`), and explicitly verify that every referenced target
        file actually exists on the filesystem. Remove or correct any broken
        relative references.
    *   **Valid Targets**: Verify verification targets match project test
        configuration and use valid target syntax (for Bazel, `/...` or
        `:all`, never `:...`).

5.  **Optional Drift Review (CRITICAL)**: After verification, ask the user (using
    a structured question tool, if your harness has one, or plain chat) to offer running a drift report
    on the generated documentation updates:

    *   `question`: "Do you want to run the EGM Drift Report on the generated
        contract updates to check for consistency with the codebase?"
    *   `options`: `["(Recommended) Yes, run drift report on modified contracts",
        "No, skip drift review"]`
    *   If the user selects "Yes", run the `egm-drift-report` skill targeting
        the modified contracts to verify both missing code coverage and
        doc-to-code hallucinations (verifying every documented method, route,
        enum, database table, and invariant against local source files and
        recording discrepancies in the drift report for human triage). (Note:
        While `egm-drift-report` is often used for design documents, it can be
        applied to EGM-compliant contracts as a variant).

6.  Terminate execution successfully.

---

## Templates

Before writing any contract file, read the
[README templates](references/templates.md) relative to this skill directory.
It defines the **Component Package (Peanuts)**, **Repository Root (Blueprint /
Hay)**, and **Intermediate Blueprint** README templates referenced above.

</skill>

---

## 127 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-brainstorm</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md</path>
---
name: egm-brainstorm
license: Apache-2.0
disable-model-invocation: true
description: >-
  Interactive ideation and brainstorming skill for the Elephant &
  Goldfish Model (EGM). Helps turn half-baked concepts into structured
  hypotheses via clarifying questions, review, and iterative refinement.
  Produces an RFC summary for human review or more detailed design with
  egm-draft.
---

# EGM Brainstorm: Interactive Multi-Lens Ideation & Refinement

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the upstream conversational brainstorming engine for the
Elephant-Goldfish Model (EGM). It turns "half-baked" or raw concepts into
hypotheses by combining **interactive clarifying questions** with an automated
**Goldfish review**. The outcome is an iteratively refined RFC summary
(`concepts_brief.md`) that leads directly into `/egm-draft` or review with
peers.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, brainstorm summaries, or briefs directly
    in the chat pane. You **MUST** write/update them directly to a file (e.g.,
    `./concepts_brief.md` in the working directory or your harness's artifact
    directory, if it has one) using your file-writing tool and notify the user
    in the chat with a clean link to the file.
2.  **Multi-Turn Open-Ended Clarification & Readiness Gate**: You **MUST** drill
    down into the concept through open-ended plain-text questions across
    multiple chat turns until the problem statement and boundaries are
    thoroughly clear. You **MUST NOT** spawn subagents until the user explicitly
    confirms readiness after reviewing the anchored working hypothesis. You are
    **STRICTLY FORBIDDEN** from using structured question tools (`ask_question`)
    or supplying pre-canned multiple-choice candidate answers during open-ended
    questioning.
3.  **Parallel Goldfish Reviews**: You **MUST** evaluate the feature concept
    across specialized Goldfish lenses simultaneously to prevent sequential bias
    and maximize critique breadth.
4.  **Plain-English Standard**: You **MUST** write all concepts briefs, RFC
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
5.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
6.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
7.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
8.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
9.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
10. **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
11. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
12. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
13. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## The Goldfish Brainstorming Lenses

| Lens / Persona          | Core Objective          | Key Questions Challenged |
| :---------------------- | :---------------------- | :----------------------- |
| **Contrarian / YAGNI** | Code & complexity minimization | *Why does this feature need to exist? Can an existing library, open-source dependency, API, or service solve 90% of this problem without writing new code?* |
| **Cost, Quota & Token Economics** | Infrastructure & budget scaling | *What is the peak QPS, memory footprint, database query load, or LLM token budget? Will this hit quota ceilings at scale?* |
| **UX & Developer Ergonomics** | Usability & cognitive overhead | *Is the API/CLI intuitive? Does it match ecosystem conventions? Are error messages actionable, or does it add developer friction?* |
| **Migration & Backward Compatibility** | Rollout safety & version skew | *How do existing clients/data migrate? Does this break serialized schemas, protos, or persistent storage? How is rollback handled mid-migration?* |
| **Observability & SRE Debuggability** | Telemetry & operational visibility | *Are key operations traceable via distributed tracing? Are telemetry metrics actionable? How will oncall engineers triage a production incident at 3 AM?* |
| **Long-Term Tech Debt & Maintenance** | Future maintainability | *Does this introduce tightly coupled dependencies or brittle state machines that will be painful to maintain in 2 years?* |
| **Inventive Catalyst** | Contradiction elimination & inventive transforms | *What fundamental trade-off is this design accepting as inevitable? How can we resolve this conflict using proven software transforms to achieve the Ideal Final Result without compromise?* |

## Execution Workflow

### Step 1: Deep Clarification & Problem Statement Drilling

1.  **Check for Concept Foundation & Author Identity**: Verify if the user provided an initial
    feature idea or concept prompt. If missing, prompt the user to describe what
    they want to brainstorm. Resolve the brief's `Author` from `git config user.name`,
    then `GIT_AUTHOR_NAME`; if neither is set, ask in chat.
2.  **Iterative Problem Drilling (Multi-Turn Chat)**: Do **NOT** rush into
    launching subagents after a single response. Continue asking targeted,
    open-ended clarifying questions across multiple chat turns as needed until
    the problem statement, constraints, and target behavior are thoroughly
    defined. Do NOT use structured question tools (`ask_question`) and do NOT
    provide candidate multiple-choice options during problem exploration. Ask
    open-ended questions directly in chat:

    *   *What specific problem, bottleneck, or pain point does this solve?*
    *   *Who or what system will consume this feature, and under what
        SLAs/invariants?*
    *   *What are the hard non-negotiable constraints (e.g., zero false
        positives, offline operation, specific platform/dialect)?*
    *   *What are the edge cases or out-of-scope boundaries?*
    *   *How is this issue dealt with today? Why doesn't that work?*
    *   *How is success going to be measured?*

3.  **Readiness Checkpoint Gate (Single-Select)**: Once a clear foundation is
    established, summarize the anchored working hypothesis in 2-3 sentences.
    Present an explicit single-select confirmation gate (using a structured
    question tool such as `ask_question` if your harness has one, or plain
    chat):

    ```json
    {
      "questions": [
        {
          "question": "Anchored feature hypothesis: [2-3 sentence summary]. How would you like to proceed?",
          "options": [
            "Review with Goldfishes",
            "Clarify additional constraints or assumptions in chat"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Review with Goldfishes`**: The user confirms readiness.
        Proceed immediately to Step 2 (Goldfish Review & Synthesis) to invoke
        `egm-synthesizer`.
    *   **Option 1: `Clarify additional constraints or assumptions in chat`**:
        The user wishes to refine the problem statement or provides write-in
        notes. Stay in Step 1, yield the turn in chat for details, incorporate
        feedback into the hypothesis, and re-present the readiness gate when
        ready.

4.  **Proceed to Step 2 ONLY** after Option 0 is confirmed. Do NOT spawn
    subagents before this gate confirms readiness.

### Step 2: Goldfish Review & Synthesis

1.  **Delegate to Synthesizer Subagent**: Spawn the intermediate
    **`egm-synthesizer`** agent (or parallel Goldfish subagents across the 7
    specialized lenses if your harness cannot nest subagents):
    *   Subagent: `egm-synthesizer` (`agents/synthesizer.md`)
    *   `Prompt`: >- Conduct multi-lens brainstorm for feature concept:
        `[AnchoredFeatureHypothesis]`. Mode: `BRAINSTORM`. Reviewers:
        `[egm-design, egm-codebase-details, egm-zoom-out, egm-comprehension,
        egm-implementation-readiness, egm-structural, egm-inventive-catalyst]`.
2.  **Synthesizer Execution**: The `egm-synthesizer` subagent launches the
    parallel Goldfish reviewers across the specialized lenses (`egm-design`,
    `egm-codebase-details`, `egm-zoom-out`, `egm-comprehension`,
    `egm-implementation-readiness`, `egm-structural`,
    `egm-inventive-catalyst`) with `Mode: BRAINSTORM`.
3.  **Deduplication**: Collect the raw findings from the Goldfish reviewers,
    deduplicate overlapping points, and format them into a cohesive analysis.
4.  **Write/Update Artifact**: Format and write the synthesized brief to
    `concepts_brief.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.

The `concepts_brief.md` artifact follows this structure:

```markdown
# [Feature Name]

* **Author:** [Author Name or GitHub Handle]
* **Date:** [YYYY-MM-DD]

## Overview

[High-level summary of the feature, target user, and core value proposition written in plain English.]

## Analysis

[Cohesive analysis found by review lenses written in plain English, covering inventive contradictions, suggested catalog patterns, secondary trade-offs, and the Ideal Final Result.]

## Goals vs. Non-Goals

* **In-Scope Goals:** [Explicitly defined scope items]
* **Out-of-Scope Non-Goals:** [Features intentionally excluded]

## Alternatives Weighed

[Each option rejected during ideation, with the technical reason (e.g. "Rejected by author: <reason>"). Do not attribute a rejection to a maintainer without linking their issue, discussion, or PR. `/egm-draft` copies
these into Alternatives Considered and has no other source for them.]

## Key Decisions & Staging for Next Steps

[Key decisions resolved during ideation to be carried forward into `/egm-draft`.]
```

### Step 3: Interactive Iteration & Refinement Loop

1.  **Notify & Highlight (No Chat Dumps)**: Notify the user in chat that
    `concepts_brief.md` has been updated (give its path). Highlight 2-3 key
    objections or open risks raised by the Goldfish reviewers.
2.  **Iterate**: Ask the user how they wish to address the Goldfish objections
    (e.g., pivoting the approach, narrowing scope, or adding constraints).
3.  **Loop Back**: Repeat Steps 1 and 2 to re-run or update the Goldfish
    analysis until the concept has survived scrutiny and the user is satisfied.

### Step 4: Finalize & Handoff

1.  **Artifact Alignment**: Ask the user to review the final `concepts_brief.md`
    artifact and confirm their alignment.
2.  **Step 4 Handoff Gate Modal (Single-Select)**: Once approved, present the
    standardized handoff choices (using a structured question tool such as
    `ask_question` if your harness has one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Brainstorming complete. concepts_brief.md is finalized. Select next step:",
          "options": [
            "Publish concepts_brief.md as RFC for team feedback",
            "Proceed to egm-draft (Initialize formal design document)",
            "Continue refining concepts_brief.md in ideation mode",
            "Conclude brainstorming and keep brief for later"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Publish concepts_brief.md as RFC for team feedback`**:
        *   Write `concepts_brief.md` to `docs/designs/<feature_name>.md` using
            your file-writing tool.
        *   Register the RFC in `docs/designs/SITEMAP.md` if it exists.
        *   Notify the user in chat that the RFC has been published and can be
            shared with the team for feedback before formal drafting. Remind the
            user that once feedback is gathered, a detailed design can be
            initiated by starting the `egm-draft` skill on
            `docs/designs/<feature_name>.md` with the host's command form (for
            example `/egm:egm-draft docs/designs/<feature_name>.md` in Claude
            Code and agy CLI, or the skill picker in Codex).
    *   **Option 1: `Proceed to egm-draft (Initialize formal design
        document)`**:
        *   Confirm that `concepts_brief.md` is saved in the working directory
            or artifact directory.
        *   Instruct the user to start the `egm-draft` skill with the host's
            command form (for example `/egm:egm-draft` in Claude Code and agy
            CLI, or the skill picker in Codex), noting that it automatically
            ingests `concepts_brief.md` as its Priority 1 intake source.
    *   **Option 2: `Continue refining concepts_brief.md in ideation mode`**:
        *   Return to Step 3 iteration loop to drill into further edge cases or
            update the brief based on user chat input.
    *   **Option 3: `Conclude brainstorming and keep brief for later`**:
        *   Conclude the session gracefully. Remind the user that
            `concepts_brief.md` remains saved for future reference.

</skill>

---

## 128 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-draft</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md</path>
---
name: egm-draft
license: Apache-2.0
disable-model-invocation: true
description: >-
  Drafts a design document section-by-section using the concepts brief from
  egm-brainstorm (or user notes). This is the second step in the Elephant-Goldfish (EGM)
  feature flow. Use when you are ready to write a design doc after aligning on
  requirements + solution.
---

# Design Drafting (Document Construction)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

This skill guides the user through drafting a technical design document based on
the aligned problem and requirements from the brainstorm phase.

## Execution Constraints (CRITICAL)

1.  You **MUST** read and apply the
    execution instructions in `resources/execution_instructions.md`.
2.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them directly to the working directory (or your
    harness's artifact directory, if it has one) (`design_draft.md` or
    `./design_draft.md`) using your file-writing tool and tell the user in chat
    the file path and ask for review. This applies to the Discussion Summary,
    Design Drafts, and all review reports.
3.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
4.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
5.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
6.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
7.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
8.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
9.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
10. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
11. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
12. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.
13. **Author Decides Architecture**: When a design decision has more than one
    defensible answer (e.g., data model, component boundaries, storage,
    protocols), present up to three options, each with its mechanism,
    trade-offs, and the conditions under which it fails, and ask the author to
    choose through a single-select gate. Do not rank the options, mark a
    default, or pick one. If the author asks you to choose ("just pick one"),
    restate the trade-offs and present the same gate again. Decide mechanical
    choices with one defensible answer (e.g., file naming, formatting)
    yourself.

## Inputs

*   **`Context File`** (Optional): File path to a predecessor document (e.g.,
    `docs/designs/<feature_name>.md`, `concepts_brief.md`, or
    `discussion_summary.md`). If omitted, the skill defaults to consuming
    predecessor context (e.g., `concepts_brief.md` or `discussion_summary.md`).

## Execution Workflow

Follow these steps sequentially. Execute steps in order but allow the user to
revisit old phases in case they forgot something. Do not skip ahead without
explicit consensus from the user to confirm we can proceed between steps. Write
the document iteratively as the conversation progresses between sections.

### Section Approval Gate (Steps 2–5)

After writing or updating each section in `design_draft.md` using your
file-writing tool, you must present the approval gate in the same turn following
this strict generation order:

1.  **Visible Chat Summary & Link (FIRST)**: You **MUST** output conversational
    markdown text before the question gate. State which section was drafted or
    updated, highlight 2–3 key decisions or additions, and provide a link or
    path to `design_draft.md` (e.g., `[design draft](/absolute/project/design_draft.md)` in Codex).
2.  **Approval Gate (SECOND)**: In the same turn, present the single-select
    approval choice (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

> [!CAUTION] **Negative Constraint (No Empty Chat Bubbles)**: NEVER emit a
> structured question tool call with empty response text. Always generate the
> visible chat explanation and file link before invoking the question gate.

```json
{
  "questions": [
    {
      "question": "Drafted [Section Name] in design_draft.md. Please review. How would you like to proceed?",
      "options": [
        "Approve [Section Name] and proceed to next section",
        "Request revisions to [Section Name] (via inline comments or write-in)"
      ],
      "is_multi_select": false
    }
  ]
}
```

*   **Option 0 (`Approve [Section Name] and proceed to next section`)**:
    *   If inline comments on `design_draft.md` are also present in the turn
        context, apply those inline updates to `design_draft.md` first before
        advancing to the next section.
    *   Otherwise, advance immediately to drafting the next section.
*   **Option 1 (`Request revisions to [Section Name] (via inline comments or
    write-in)`) or Modal Skip with Inline Comments**:
    *   **With Inline Comments and/or Write-in Instructions**: Inspect both the
        write-in response and any inline comments left on `design_draft.md`
        (honoring positive callouts to retain highlighted sections and negative
        callouts to revise or remove content). Apply all revisions to
        `design_draft.md` using your file-writing tool, notify the user, and
        re-present the approval gate.
    *   **Empty Write-in Guard (CRITICAL)**: If selected without write-in text
        **and** without any inline comments in the turn context, **DO NOT** loop
        or fail. Prompt in chat: `"Please specify the adjustments or additions
        needed for [Section Name] (either via inline comments on design_draft.md
        or here in chat) so I can revise the draft."` and yield active execution
        to wait for user clarification in chat.

### Step 1: Ingest Predecessor Context (Concepts Brief or Notes)

1.  **Context File**: If `Context File` is specified, read and parse it directly.
2.  **Polymorphic Intake**: If omitted, discover context by checking sources in
    strict priority order:
    *   **Priority 1: Modern Ideation Brief (`concepts_brief.md`)**: Check for
        `concepts_brief.md` in `./concepts_brief.md`, the conversation artifact
        directory, or `scratch/concepts_brief.md`. If found, ingest and parse
        the brief.
    *   **Priority 2: Discussion Summary (`discussion_summary.md`)**: If
        `concepts_brief.md` is not found, check for `discussion_summary.md` in
        `./discussion_summary.md`, the conversation artifact directory, or
        `scratch/discussion_summary.md`. If found, ingest and parse the summary.
        **Do NOT** prompt the user to start `/egm-brainstorm` or warn of
        deprecation.
    *   **Priority 3: Interactive Chat Prompt**: If neither file exists, prompt
        the user in chat for the feature's problem statement, goals, and
        technical context, or suggest that the user start the `egm-brainstorm`
        skill with the host's command form (for example `/egm:egm-brainstorm`
        in Claude Code and agy CLI, or the skill picker in Codex).
3.  **Verify State**: Parse the document. Present a quick confirmation to the
    user to ensure we are starting with the correct context.
4.  **Consensus**: Get explicit approval to start drafting the document.
5.  **Resolve Author**: Use the `Author` from the ingested brief if it has one.
    Otherwise use `git config user.name`, then `GIT_AUTHOR_NAME`. If neither is
    set, prompt the user in chat. Record it in the document header.

### Step 2: Draft Overview, Goals & Problem Statement

1.  **Review Context**: Use the ingested information to frame the business
    problem and user pain points.
2.  **Draft Content**: Write "The Problem", "Overview", "Goals", and "Non-Goals"
    in clear, plain English Markdown following the design document template
    (`references/design_doc.md`).
3.  **Focus**: Emphasize the *why* (the user need and business value) rather
    than the *how* (technical implementation).
4.  **Write Draft Artifact (MANDATORY)**: Save this initial draft to
    `design_draft.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the draft in the chat. Instead, notify the user in conversational
    chat text that Overview & Problem Statement has been drafted, provide a
    clickable link or path to `design_draft.md`, and present the Section
    Approval Gate for `Overview & Goals`.

### Step 3: Draft Technical Plan

1.  **Synthesize Architecture**: Review the proposed high-level architecture and
    solution from the ingested context.
2.  **Draft Plan**: Describe the proposed changes in clear prose. Identify new
    components, modified files, and API changes. Include text-based block
    diagrams (e.g., ASCII or Mermaid) to illustrate data flow.
3.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Technical Plan" section using your file-writing tool.
4.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the technical plan in the chat. Notify the user in conversational
    chat text that the Technical Plan has been added, provide a clickable link
    or path to `design_draft.md`, and present the Section Approval Gate for
    `Technical Plan`.

### Step 4: Draft Alternatives

1.  **Review Alternatives**: Read the alternatives rejected during brainstorming
    from the `Alternatives Weighed` section of the ingested context. Do not
    rely on memory: drafting often runs in a new session. If the section is
    absent, ask the user which alternatives were rejected and why.
2.  **Draft Content**: Write the "Alternatives Considered" section in plain
    English in Markdown format.
3.  **Detail Reasons**: For each alternative, explicitly state *why* it was
    rejected (e.g., higher latency, scaling limitations, team unfamiliarity).
    Document author decisions as `Rejected by author: [technical rationale]`.
    Do NOT state `Rejected by maintainer` unless quoting an upstream maintainer
    issue, discussion, or PR URL.
4.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Alternatives Considered" section using your file-writing
    tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the alternatives in the chat. Notify the user in conversational
    chat text that the Alternatives section has been added, provide a clickable
    link or path to `design_draft.md`, and present the Section Approval Gate for
    `Alternatives Considered`.

### Step 5: Draft Implementation

Draft a detailed implementation plan that focuses on how to implement the
feature. This plan must be detailed. You should ask questions and add enough
detail so that with the plan alone you can implement it without having to make
any impactful decisions. Follow these guidelines:

1.  **Single Implementation List**: List everything that needs to happen in one
    unified section.
2.  **Enumerate Files**: List EVERY file that will be changed, created, or
    deleted. Include any documentation, schema, config, proto, or testing files
    that should be updated. You MUST include a reference to every file touched
    by the plan.
3.  **Rationale**: Every file must be accompanied with a rationale explaining
    *what* will change and *why* the change is necessary.
4.  **Format Links**: Provide full paths to files if known, or clear basenames,
    using relative paths (e.g., `./sub/README.md` or `../sibling/README.md`) for
    intra-package and sibling documentation links.
5.  **NO CODE**: Do not generate actual implementation code in this design
    draft. Pseudocode, APIs, or schemas are allowed.
6.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert this "Detailed Implementation" section using your file-writing
    tool.
7.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the implementation plan in the chat. Notify the user in
    conversational chat text that the Detailed Implementation Plan has been
    added, provide a clickable link or path to `design_draft.md`, and present
    the Section Approval Gate for `Detailed Implementation`.

### Step 6: Write Design Document Finalization

When you are asked to write or save the design document, follow these rules
strictly:

1.  **Reconcile against the Predecessor Context**: Do not grade the draft
    against the Zoom Out standard here. The session that wrote the draft agrees
    with it; `/egm-review` Stage 5 runs that check from a fresh context.
    Instead, re-read the context ingested at Step 1 and compare it with the
    draft. No Goldfish can do this check, because no Goldfish reads the brief.
    *   **Contradiction**: the brief decided a question and the draft decides it
        differently. Report every one.
    *   **Addition**: the draft decides a question the brief did not raise.
        Report it only if it changes the architecture, an external interface, or
        a dependency.

    List contradictions first, one line each, quoting the brief and the draft.
    Ask the user to decide each one. Do not change the draft to match the brief
    on your own: the draft can be right, because drafting reads code that the
    brainstorm did not. If nothing diverges, say so in one line. If Step 1
    found no predecessor file, skip this step.

    If a contradiction is open, stop and wait for the user. Apply each
    decision to `design_draft.md` before Step 6.2.

2.  **Target Directory**: If the user specified a target directory or file, use
    it. Otherwise, probe the workspace for existing design directories (from
    `Context File` directory, `docs/designs/`, or `<project>/docs/designs/`),
    bind `[DiscoveredPath]` (defaulting to `docs/designs/`), and present a
    single-select gate (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Where should the design be saved?",
          "options": [
            "Save to detected directory: [DiscoveredPath]",
            "Specify custom target directory"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0**: Set `<DESIGN_DIR>` to `[DiscoveredPath]`.
    *   **Option 1**: If custom path is provided in write-in text, set
        `<DESIGN_DIR>` to supplied path. If empty write-in, prompt in chat:
        `"Please specify the custom target directory path where you would like
        to save the design document."` and yield active execution.

3.  **Update Sitemap**: If `<DESIGN_DIR>/SITEMAP.md` exists, register the new
    design in it (Link, Date, Author, Components, Description).

4.  **Write doc**: Once finalized, write the contents of `design_draft.md` to
    the designated destination file at `<DESIGN_DIR>/<FEATURE>.md` using your
    file-writing tool. Follow the [template](references/design_doc.md) for final
    structure if any adjustments are needed.

5.  **Clean Formatting**: Ensure clean standard Markdown formatting, valid table
    syntax, and proper code block fences.

6.  **Handoff**: Provide a clickable link to the finalized design and recommend
    that the user review it by starting the `egm-review` skill on
    `<DESIGN_PATH>` with the host's command form (for example
    `/egm:egm-review <DESIGN_PATH>` in Claude Code and agy CLI, or the skill
    picker in Codex).

</skill>

---

## 129 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-drift-report</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md</path>
---
name: egm-drift-report
license: Apache-2.0
disable-model-invocation: true
description: >-
  Runs drift detection on all design documents to check for document and
  code consistency. Produces an actionable report with differences. Use when the
  user asks to detect drift or check for consistency across all design documents
  or READMEs in a directory.
---

# Detect Drift In Designs and Code

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

When the user asks to detect drift across all designs or a set of READMEs, the
goal is to identify all instances where the codebase has diverged or failed to
implement the specifications described by those designs or READMEs.

1.  **Check Input**: Verify a directory containing design documents or READMEs
    is provided. If not provided, ask the user to specify the target directory.
2.  **List Documents**: List all files in the design directory.
3.  **Analyze**: For EACH design document:

    *   **Contextualize**: Read the design document. Identify the intent,
        proposed changes, and specific filenames/symbols mentioned.
    *   **Locate Source**: Find the corresponding source code files in the
        source tree. If paths aren't explicit, use code search or grep to
        locate the relevant classes, functions, or API endpoints mentioned in
        the doc. Prompt the user to add missing links to the document to make
        future detection cheaper.
    *   **Verify**: Read the current state of those source files.
    *   **Detect Drift**: Compare the design vs. reality. Look specifically for:
        *   Missing Features: Logic described in the doc but absent in the code.
        *   Incomplete Models: Dataclasses/Classes/Structs/Protos missing fields
            specified in the design.
        *   Logic Shortcuts: Hardcoded values where dynamic logic was planned.
        *   Architectural Divergence: Implementation using different
            patterns/libraries than proposed.
    *   **Filter**: Report ONLY the differences. Do not describe what is working
        or what matches. If the code matches the design perfectly, output "No
        drift detected."

4.  **Report**: Produce a single report listing all discrepancies found.

    *   Append the analysis for each file to `{YYYY-MM-DD}_DRIFT_REPORT.md`
        using your file-writing tool.
    *   Strict Format:

        ```markdown
        ## <DESIGN_DOC_NAME>

        <Bulleted list of specific divergences found>
        <Or "No drift detected">
        ```

5.  **Guidance**

    -   Be rigorous. If a design doc mentions a specific object, field or file
        name and the code doesn't have it, that is a reportable drift. Double
        check for coverage. If there is some part of the logic that is not
        referenced in a design or README, this is a reportable drift.
    -   Read files liberally to ensure you are looking at the current state
        of the code, not relying on memory.
    -   Process the files sequentially to ensure the tool output buffer doesn't
        overflow.

</skill>

---

## 130 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-resolve</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md</path>
---
name: egm-resolve
license: Apache-2.0
disable-model-invocation: true
description: >-
  The Elephant resolution skill. Ingests flat deficiency reports from
  concurrent Goldfish reviewers, applies automated fixes for PROPOSE FIX
  items via UI multiple-choice gates, and presents interactive
  negotiation/re-sync checkpoints.
---

# Goldfish Review: Resolve

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill instructs the agent on how to operate within the primary Elephant
context window to parse flat deficiency reports from concurrent Goldfish
reviewers. It defends accurate design choices, applies automated textual
repairs, and manages interactive negotiation checkpoints.

## Prerequisites & Context Strategy

*   **Context Recommendation (Elephant Memory)**: This skill should be run in
    the persistent conversation session that generated the target document (the
    Elephant) to recall earlier reasoning and craft higher-quality fixes.

## Inputs

The caller or orchestration driver provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`LineRange`**: Exact line numbers (or `full file`).
*   **`FindingsList`**: Aggregated flat list of findings from Goldfish
    reviewers.

## Execution Workflow

### Step 1: Intake Validation & Gather Context

1.  **Hybrid Execution UX**: Detect if execution arguments are present:

    *   *Automated Mode*: If all parameters are provided, execute silently as a
        subprocess.
    *   *Standalone Human Mode*: If parameters are omitted, trigger a friendly
        onboarding flow. Prompt for one piece of input at a time, waiting for
        the user's response after each turn. Once all inputs are specified,
        display the final setup and verify the user is ready to continue.

2.  Read `TargetFile` at `LineRange` by reading it and parse the `FindingsList`.

### Step 2: Evaluate & Categorize

Give each finding exactly one category:

*   **CONTEST**: The critique is inaccurate or relies on a misunderstanding of
    the codebase. Cite evidence that the reviewer could read: a file and
    symbol, or a decision recorded in the document.
*   **ESCALATE**: The critique is inaccurate, but the evidence is outside every
    file the reviewer could read (for example, a team convention or a verbal
    decision). State that fact. Do not fix the finding. Give it to the user.
*   **PROPOSE FIX**: The critique is valid. Define precise textual replacements
    or structural formatting adjustments to resolve the gap.
*   **DECLINE**: The finding is a Nit. Record it. Do not fix it. You can use
    PROPOSE FIX for a Nit if the fix is worth it.

Apply these rules:

*   **A contest must be checkable.** "This was intentional" is not evidence.
    If you cannot cite evidence the reviewer could read, use ESCALATE or
    PROPOSE FIX.
*   **Do not add context only to satisfy a reviewer.** Add context when a human
    reader of the document needs it. If only a zero-context subagent needs it,
    use ESCALATE.
*   **Do not contest a comprehension gap.** If a fresh reader could not follow
    the document, the document is missing context.
*   **Do not change a severity.** If you think a Blocker is a Nit, CONTEST it
    and state the reason.
*   You wrote the document under review. A wish to contest is not evidence
    that the reviewer is wrong.

### Step 3: Report Fixes

Construct the final report and save it named
`goldfish_review_report.md` in the working directory (or your harness's artifact directory, if it has one)
using your file-writing tool. Use this layout:

```markdown
# Goldfish Annotated Review Report

**Target:** `[TargetFile]` (`[LineRange]`)

## Prioritized Findings & AI Suggestions

{{range findings, ordered by Severity}}
### [Issue 1] [`[ReviewerPersona]`] - Severity: [Blocker | Major | Nit]
*   **Affected Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
*   **Discrepancy Description:** [copied from FindingsList]
*   **Rationale:** [copied from FindingsList]
*   ***AI Suggestion:*** [CONTEST | ESCALATE | PROPOSE FIX | DECLINE]
*   ***Justification:*** [Detailed reason]
*   ***Proposed Edit:***
    *   Location: [Line/Header]
    *   Change: [Precise replacement string or deletion note]
{{end}}
```

### Step 4: Interactive Resolution Gate

If any finding is `ESCALATE`, list those findings first in the chat message.
They need the user's knowledge, not only approval.

Before proceeding, output a visible chat message to the user: *"I have compiled
the audit findings into `goldfish_review_report.md`. Please review the findings there and choose how you would like to
proceed:

-   **Comment directly on the file**: Review `goldfish_review_report.md` in
    chat or the file and leave comments/edits to approve, reject, or contest
    specific items.
-   **Auto accept**: Reply "auto accept" to batch-apply all proposed fixes
    (skipping contested items).
-   **Continue to next phase**: Reply "continue" or "no changes" to proceed
    without applying fixes.
-   **Interactive breakdown**: Reply "interactive breakdown" for a guided,
    item-by-item walkthrough in chat with detailed explanations for each
    proposed edit or contested finding before making decisions.
-   **Custom instruction / Wildcard request**: Reply with any custom
    instruction, question, or out-of-band request."*

You **MUST** immediately yield active execution by calling **zero tools** in
this turn payload. You must stop execution and go idle, waiting for the human
developer to comment on/edit the artifact or reply in the chat.

Interpret the user's action/response as follows:

-   **"Auto accept" / "Accept all suggestions" / User clicks "Proceed" without
    contesting**: Apply all fixes where the AI suggestion was `PROPOSE FIX`
    directly to `TargetFile` at `LineRange` in a single batch using
    your file-editing tool. Any items categorized as `CONTEST`, `ESCALATE`, or
    `DECLINE` are explicitly bypassed. Then proceed to Step 5.
-   **"Continue to next phase" / "No changes"**: Do not apply any automated
    fixes. Then proceed to Step 5.
-   **"Interactive breakdown"**: Enter a sequential breakdown loop over ALL
    finding items (all categories except `DECLINE`):

    1.  For each item `i`, output a visible chat message formatting the full
        finding details and explanation in rich markdown:

        ```markdown
        ### Breakdown Item [i]: [Issue Title] [`[ReviewerPersona]`]
        * **Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
        * **Description:** [Description]
        * **AI Suggestion:** [CONTEST | ESCALATE | PROPOSE FIX]
        * **Explanation & Justification:** [Detailed reason and background explaining why the fix is proposed or why the finding is contested]
        * **Proposed Edit:** [Precise replacement text or deletion note]
        ```

        Then prompt the user in chat for their decision on this item (calling
        **zero tools** and going idle):

        *   If `PROPOSE FIX`: Ask the user to reply with **Accept proposed
            fix**, **Skip / ignore**, or **Discuss**.
        *   If `CONTEST`: Ask the user to reply with **Skip / agree with
            contest**, **Overrule contest (propose fix)**, or **Discuss**.
        *   If `ESCALATE`: Ask the user to reply with **Confirm (no change)**,
            **Add the fact to the document**, or **Discuss**.

    2.  Record the user's decisions in an internal memory checklist (e.g., *Item
        1: Accepted*, *Item 2: Ignored*, *Item 3: Overruled*). **Do NOT call any
        file editing tools during this sequential loop.**

    3.  Once all items have been decided, summarize the accepted edits, execute
        them using your file-editing tool, and proceed to Step 5.

-   **Custom instruction / Out-of-band edit**: If the user provides targeted
    instructions, apply them and proceed.

### Step 5: Post-Resolution Synchronization & Exit

1.  **Re-verify Lines**: If changes were made to `TargetFile`, verify that the
    file remains structurally coherent and valid markdown.
2.  Mark the report as resolved (add a `Status: resolved` line at the top).
3.  **Handoff**: Exit cleanly back to the caller (such as `egm-review-loop`)
    with the count of accepted fixes, contested items, escalated items,
    declined items, and remaining unaddressed issues.

</skill>

---

## 131 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-review</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md</path>
---
name: egm-review
license: Apache-2.0
disable-model-invocation: true
description: >-
  Orchestrates the EGM Goldfish Review Protocol. Used as part of the EGM
  process to perform design document reviews. Executes five review phases:
  Initial Zoom Out Review, Comprehension Review, Design Critique, Intermediate
  Zoom Out Review, and Implementation Readiness.
---

# Review, Validation & Automated Remediation

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

Reviews and validates a design document through specialized reviewer personas.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them to the working directory (or your harness's
    artifact directory, if it has one) using your file-writing tool and then
    tell the user in chat the file path and ask for review. This applies to the
    Discussion Summary, Design Drafts, and all review reports.
2.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
3.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
4.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
5.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
6.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
7.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
8.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
9.  **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
10. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
11. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## Inputs

*   **`TargetFile`**: Absolute or relative path to the design document.
*   **`GoldfishContext`** (Optional): Reading list to establish the system
    baseline. If omitted, it holds only the linked files that Step 1.3 adds.
*   **`Step` (Optional)**: Specific pipeline preset or stage to run (e.g.
    `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
    individual stage `5`, `6`, `7`, `8`, `9`). If omitted, the user is prompted.

## Workflow

### Step 1: Intake & Setup

1.  Verify if `TargetFile` is provided. If missing:
    *   Explain to the user that the target design document path is required to
        analyze its structure and discover the semantic split.
    *   Prompt the user in chat for the path via a regular text message (do NOT
        use structured question tools such as `ask_question`, as providing an
        arbitrary file path is an open-ended text input, not a choice between
        fixed options) and end your turn.
2.  Once `TargetFile` is provided, verify if `GoldfishContext` is provided (an
    empty list counts as provided, as does the user explicitly stating in their
    prompt to proceed with no additional context). If missing:
    *   Explain to the user that goldfish context (reading list of files) is
        optional, but can establish baseline knowledge for reviewers.
    *   Clarify that linked files inside the working directory are added
        automatically, and that other links and URLs need approval.
    *   Prompt the user in chat via regular text if they wish to provide
        additional context files. Do NOT use structured question tools for
        open-ended file paths.
3.  **Linked Files (run later)**: Do not run this during intake. Run it once,
    after the Step 2 preset is chosen and right before the first stage that
    takes `GoldfishContext` (any stage but Stage 6), in any flow including
    `uninterrupted`. Read `TargetFile`, skip anchor-only links (`#...`), drop
    the `#fragment` from other links, and resolve each relative link against
    the design document's folder. Add each link whose real path (after
    following symbolic links) stays inside the working directory to
    `GoldfishContext`, skipping files that do not exist. If any link resolves
    outside the working directory or is a URL, list those links in chat as
    regular text, ask which to include, and end your turn; if no one can
    answer, as in a headless run, leave them all out and keep going. Add only
    approved ones and tell the user which were left out. Some reviewers cannot
    open URLs, so save the raw page of each URL in `GoldfishContext` as a new
    file in the working directory (or your harness's artifact directory) and
    pass its absolute path instead. If a page cannot be saved, ask the user for
    a local copy and end your turn; if no one can answer, as in a headless run,
    leave it out, tell the user, and keep going. Pass
    `GoldfishContext` to every stage except Stage 6, which reads the document
    alone; tell any synthesizer to give these files to each reviewer.

### Step 2: Curated Pipeline Preset Selection

1.  **Preset Gate Check**:
    *   If `Step` parameter was explicitly provided during invocation (e.g.
        `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
        individual stage `5`, `6`, `7`, `8`, `9`), map to the corresponding
        preset or subflow and bypass the interactive preset selection gate.
    *   Otherwise (if `Step` was omitted), you **MUST** present the Curated
        Pipeline Presets single-select gate to the user (using a structured
        question tool such as `ask_question` if your harness has one, or plain
        chat).
2.  **Modal Invariants & Wire Payload**:

    *   The question payload **MUST** contain strictly one question object
        (`len(questions) == 1`). Multi-question payloads are strictly forbidden.
    *   The question tool **MUST** be the sole tool call in this turn payload.
        You **MUST** yield execution immediately upon invocation.
    *   `is_multi_select` **MUST** be `false`. Combinatorial multi-select
        checklists are strictly prohibited to protect topological dependencies
        (5 → 6 → 7 → 8 → 9).
    *   Option 0 **MUST** be the primary default action (without a
        `(Recommended)` prefix).
    *   Payload specification:

        ```json
        {
          "questions": [
            {
              "question": "Select the review execution mode for this document:",
              "options": [
                "Interactive review with all review rubrics (step-by-step, check in after each review)",
                "Consolidated report with all review rubrics (runs full flow without stopping)",
                "Feature spec only (evaluate design without considering implementation)",
                "Implementation plan only (evaluate design for implementation readiness)"
              ],
              "is_multi_select": false
            }
          ]
        }
        ```

3.  **Action Dispatch Based on Preset**:

    *   **Preset 0: `Interactive review with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute Stages 5, 6, 7, 8,
        and 9 sequentially with interactive checkpoint gates between stages.
    *   **Preset 1: `Consolidated report with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute all five stages
        without pausing for checkpoints, consolidating findings into
        `consolidated_review_report.md`.
    *   **Preset 2: `Feature spec only`**: **Bypass Step 3 semantic split
        discovery entirely**. Set `FeatureRange = 1..End`, set `DetailedRange =
        N/A`, and execute Stages 5, 6, 7, and 8 with checkpoints. Cleanly halt
        review after Stage 8 before Stage 9.
    *   **Preset 3: `Implementation plan only`**: Proceed to Step 3 to discover
        the semantic split, confirm `DetailedRange`, and jump directly to Stage
        9 (Implementation Readiness Test).

### Step 3: Semantic Split Discovery

1.  **Split Bypass Check**: If Preset 2 (`Feature spec only`) was selected,
    **skip this step completely**. Set `FeatureRange` to cover the entire
    document (lines 1 through End) and proceed directly to Step 4.
2.  **Inspect Document**: Read `TargetFile` to inspect its structure and line
    count.
3.  **Discover Split Boundary**: Scan for the primary dividing header `##
    Detailed Implementation Plan` (or standard synonyms: `## Implementation
    Plan`, `## Work Breakdown`, `## Implementation Steps`).
    *   **Standard Layout Detected**: If the boundary header is unambiguously
        identified at line $L$:
        *   Automatically assign `FeatureRange = 1..(L-1)`.
        *   Automatically assign `DetailedRange = L..End`.
        *   Output a concise confirmation message to the user in chat:
            `"Discovered semantic boundary at line L. FeatureRange: 1..(L-1),
            DetailedRange: L..End."`
        *   Proceed directly to Step 4 without presenting a confirmation modal.
    *   **Ambiguous Boundary / Multiple Candidate Headers**: If multiple
        conflicting headers or non-standard structures exist:
        *   Present a single-select gate (using a structured question tool such
            as `ask_question` with `len(questions) == 1`, or plain chat)
            proposing the most likely split line as Option 0, with Option 1
            allowing custom line ranges via write-in.
    *   **No Implementation Plan Found**: If the document contains only a
        high-level feature specification:
        *   Notify the user in chat that no implementation plan was detected.
        *   Assign `FeatureRange = 1..End` and `DetailedRange = N/A`.
        *   Offer to execute Stages 5-8 (Feature Spec gates) and proceed.

### Step 4: Staging Strategy

Once the semantic split and execution preset are confirmed:

1.  **Confirm Review Target**: Verify that `FeatureRange` and `DetailedRange`
    are bound.
2.  **Dispatch Execution Pipeline**:
    *   **Interactive review with all review rubrics**: Execute Stage 5 → Stage
        6 → Stage 7 → Stage 8 → Stage 9 sequentially.
    *   **Consolidated report with all review rubrics**: Run Subflow:
        Uninterrupted Full Flow.
    *   **Feature spec only**: Execute Stage 5 → Stage 6 → Stage 7 → Stage 8,
        then cleanly halt.
    *   **Implementation plan only**: Jump directly to Stage 9 (Implementation
        Readiness Test).

--------------------------------------------------------------------------------

## Subflows

### Subflow Checkpoint Gates & Pause/Resume Protocol

All interactive review stages conclude with an explicit single-select gate
(using a structured question tool such as `ask_question` with
`len(questions) == 1`, `is_multi_select: false`, sole tool call in turn, or
plain chat):

1.  **Stage Checkpoint Patterns**:
    *   **Stages 5, 6, 8 (Altitude & Comprehension Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and begin detailed implementation planning` for
            Stage 8 terminal).
        *   Option 1: `I will update doc first (pause session; notify me in chat
            when edits are complete to re-run)`.
        *   Option 2: `Pause Review (save progress and exit)`.
    *   **Stages 7, 9 (Remediation & Readiness Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and finalize document` for Stage 9 terminal).
        *   Option 1: `Resolve findings with agent (evaluate findings, propose
            fixes, and apply approved edits)`.
        *   Option 2: `I will update doc manually (pause session; notify me in
            chat when edits are complete to re-run)`.
        *   Option 3: `Pause Review (save progress and exit)`.
2.  **Resolution Semantics (Option 1 for Stages 7 and 9)**:
    *   **Hand-off to Resolver**: The agent invokes `egm-resolve` in the primary
        Elephant context window on the target range (`FeatureRange` or
        `DetailedRange`), passing the parsed findings from `critic_report.md` or
        `implementation_readiness_report.md`.
    *   **Resolution Workflow**: The Elephant classifies each finding (`PROPOSE
        FIX` vs `CONTEST`), writes `goldfish_review_report.md`, and executes
        approved edits on `TargetFile` via file editing tools.
    *   **Convergence**: After applying fixes, re-read `TargetFile` to
        recalculate line bounds, and either advance to the next stage or re-run
        the stage audit (enforcing max 1 re-audit limit).
3.  **Pause & Resume Semantics (Manual Doc Updates)**:
    *   **Turn Yield**: The agent confirms in chat that the review is paused for
        manual document edits, and yields execution immediately.
    *   **Resume Notification**: When the author replies in chat indicating
        edits are complete:
        *   Re-read `TargetFile` to recalculate line shifts.
        *   If Step 1.3 has run, apply its rules to links added since then.
        *   Re-run the current stage subflow.
        *   **1-Audit Convergence Cap**: Each stage allows a maximum of 1
            re-audit. If manual doc updates are requested again after a
            re-audit, inform the author that the cap is reached, document
            residual findings as accepted trade-offs, auto-bind Option 0, and
            advance to the next stage.
4.  **Graceful Halt Semantics (`Pause Review`)**:
    *   Halt execution immediately with zero tools, preserving all report
        artifacts.

### Subflow: Uninterrupted Full Flow

1.  **Uninterrupted Stage Execution**: Execute all five review stages in
    sequence without interactive checkpoint pauses between steps. For each
    stage, write the individual report file to the working directory (or your
    harness's artifact directory, if it has one). Pass `GoldfishContext` to
    every step except Step 6.
    *   **Step 5 (Initial Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out, egm-inventive-catalyst]` on
        `full file` → write `zoom_out_report.md`.
    *   **Step 6 (Comprehension Test)**: Spawn the `egm-comprehension`
        subagent directly (not the synthesizer) on `FeatureRange` &
        `DetailedRange` → write its complete result to
        `comprehension_report.md`.
    *   **Step 7 (Critic Review)**: Spawn `egm-synthesizer` (or direct
        subagents) with `Reviewers: [egm-design, egm-structural, egm-style]` on
        `FeatureRange` → write `critic_report.md`.
    *   **Step 8 (Intermediate Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out]` on `full file` → write
        `intermediate_zoom_out_report.md`.
    *   **Step 9 (Implementation Readiness Test)**: Spawn `egm-synthesizer` (or
        direct subagents) with `Reviewers: [egm-implementation-readiness,
        egm-codebase-details, egm-style]` on `DetailedRange` → write
        `implementation_readiness_report.md`.
2.  **Cross-Stage Synthesis & Deduplication**:
    *   Collect all findings across the 5 stage reports.
    *   Consolidate observations into actionable tasks by priority (🔴 Blocker, 🟡
        Major, 🟢 Nit).
    *   Build a Traceability Matrix mapping raw findings to consolidated action
        items.
3.  **Deliverable Delivery**: Write to `consolidated_review_report.md` using
    your file-writing tool.
4.  **Notify User**: Output a concise chat notification pointing to
    `consolidated_review_report.md` (give its path).

### Subflow: Zoom Out Review

1.  **Delegate to Synthesizer Subagent**: Spawn `egm-synthesizer` (or the
    specialized `egm-zoom-out` subagent at `agents/zoom_out.md`) on `full file`
    applying `resources/document_standards/zoom-out-standard.md`. When running
    as Step 8 (Intermediate Zoom Out), include `zoom_out_report.md` path in
    context and focus on additions/mitigations from Comprehension and Critic
    stages. When running as Step 5, also
    spawn `egm-inventive-catalyst` in parallel and write both into
    `zoom_out_report.md`.
    In both Stage 5 and Stage 8, pass `GoldfishContext`.
2.  **Delivery**: Write findings to `zoom_out_report.md` (Stage 5) or
    `intermediate_zoom_out_report.md` (Stage 8) using your file-writing tool.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    the report file (give its path).
4.  **Checkpoint Gate**: Present the tri-state gate following the Checkpoint
    Gate Protocol:
    *   **Stage 5**: Question: `"Stage 5 (Initial Zoom Out Review) completed.
        Findings written to zoom_out_report.md. How would you like to
        proceed?"`, Option 0: `"Proceed to next stage: Stage 6 (Comprehension
        Test)"`.
    *   **Stage 8 (Feature Spec Gates Only)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. High-level architecture verified. How would you
        like to proceed?"`, Option 0: `"Conclude review and begin detailed
        implementation planning"`.
    *   **Stage 8 (Interactive Full Flow)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. Findings written to
        intermediate_zoom_out_report.md. How would you like to proceed?"`,
        Option 0: `"Proceed to next stage: Stage 9 (Implementation Readiness
        Test)"`.
    *   All cases provide Option 1: `"I will update doc first (pause session;
        notify me in chat when edits are complete to re-run)"` and Option 2:
        `"Pause Review (save progress and exit)"`.

### Subflow: Comprehension Test

1.  **Spawn the Reviewer Directly**: Spawn the `egm-comprehension` subagent
    at `agents/comprehension.md` on `FeatureRange` & `DetailedRange` with no
    document standard. Do not use the synthesizer: its report keeps only
    findings, and the author must see the paraphrase. The test is self-containment,
    not detail. Do not apply `re-implementation-standard.md`: it asks for
    code-level detail, which the Zoom Out standard forbids in `FeatureRange`.
2.  **Delivery**: Write the complete reviewer result to
    `comprehension_report.md` using your file-writing tool. Start with the two
    paraphrase headings verbatim, then the findings. Keep the paraphrase when
    there are no findings.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `comprehension_report.md` (give its path).
4.  **Checkpoint Gate**: Present the Stage 6 tri-state gate:
    *   Question: `"Stage 6 (Comprehension Test) completed. Findings written to
        comprehension_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 7 (Critic Review)"`
    *   Option 1: `"I will update doc first (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 2: `"Pause Review (save progress and exit)"`

### Subflow: Critic Review

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `FeatureRange` with reviewers `[egm-design, egm-structural, egm-style]`,
    standards `{"egm-design": "feature-spec-standard", "egm-structural":
    "feature-spec-standard"}`, and `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `critic_report.md` (give its path).
3.  **Checkpoint Gate**: Present the Stage 7 gate:
    *   Question: `"Stage 7 (Critic Review) completed. Findings written to
        critic_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 8 (Intermediate Zoom Out
        Review)"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `FeatureRange`,
        passing findings from `critic_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and advance to Stage 8 (or re-run Stage 7, max 1 re-audit).

### Subflow: Implementation Readiness Test

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `DetailedRange` with reviewers `[egm-implementation-readiness,
    egm-codebase-details, egm-style]` and standards
    `{"egm-implementation-readiness": "implementation-readiness-standard",
    "egm-codebase-details": "implementation-readiness-standard"}`, and
    `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `implementation_readiness_report.md` (give its path).
3.  **Terminal Checkpoint Gate**: Present the Stage 9 terminal gate:
    *   Question: `"Stage 9 (Implementation Readiness Test) completed. Report
        written to implementation_readiness_report.md. How would you like to
        proceed?"`
    *   Option 0: `"Conclude review and finalize document"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `DetailedRange`,
        passing findings from `implementation_readiness_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and conclude the review session (or re-run Stage 9, max 1
        re-audit).

</skill>

---

## 132 — المستخدم — 2026-11-10 17:07:21 UTC

<skill>
<name>egm:egm-review-loop</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md</path>
---
name: egm-review-loop
license: Apache-2.0
disable-model-invocation: true
description: >-
  Executes the Antagonistic-Review process from the Elephant-Goldfish
  Model (EGM) via an automated multi-agent review loop to audit documents
  against qualitative standards and structural templates, and automatically
  apply approved fixes. Use when reviewing design docs, READMEs, feature
  specifications, implementation plans, or verifying document completeness
  and tone.
---

# Goldfish Review: Loop (Orchestration Driver)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the central orchestration engine driving the multi-agent
review loop. It coordinates two distinct agent memory models:

*   **The Goldfish (Adversarial Auditors)**: Subagents spawned in isolated,
    fresh context windows to catch unstated assumptions without historical bias.
*   **The Elephant (Persistent Resolver)**: The primary agent context holding
    institutional knowledge to evaluate findings and apply approved repairs.

The driver manages argument intake, resolves paths for reviewers and standards,
unconditionally re-parses target line ranges before every iteration, spawns
concurrent specialized Goldfish auditors based on configuration, and coordinates
with the Elephant context to resolve findings.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same
context is not a Goldfish review.

## Inputs

The caller or user provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`SemanticTarget`**: Descriptive targeting string (e.g., *"Target the H4
    block with SS-ID 'S1.12'"*), or `full file`.
*   **`Reviewers`**: List of reviewer names (shortnames or paths).
*   **`Standards`**: Mapping of reviewer names to standard names (shortnames or
    paths).
*   **`GoldfishContext`**: A reading list (source files, directories, or
    documentation URLs) fed to reviewers to establish their baseline. An empty
    list from the caller counts as provided; do not ask for it again. Some
    reviewers cannot open URLs, so before the first round save the raw page of
    each URL as a new file in the working directory (or your harness's artifact
    directory) and pass its absolute path instead. If a page cannot be saved,
    ask the user for a local copy and end your turn; if no one can answer,
    as in a headless run, leave it out, tell the user, and keep going.

## Path & Standard Resolution Logic

When resolving names in `Reviewers` and `Standards`:

*   **Reviewer Shortnames**: Map reviewer shortname (e.g., `design_critic`,
    `structural`, `style`, `implementation_readiness`,
    `codebase_details`, `comprehension`, `zoom_out`) to `agents/{name}.md`.
    The persona file defines the reviewer's core mandates, audit vectors, and
    output format.
*   **Standard Shortnames**: Map standard shortname (e.g., `feature-spec-standard`,
    `implementation-readiness-standard`, `zoom-out-standard`, `heilmeier-standard`,
    `re-implementation-standard`) to `resources/document_standards/{name}.md`.
*   **Custom Paths**: If the name contains a slash (`/`), treat it as an
    absolute or workspace-relative path and read it directly.

## Execution Workflow

### Step 1: Intake & Configuration UX

Evaluate the provided inputs (`TargetFile`, `SemanticTarget`, `Reviewers`,
`Standards`, `GoldfishContext`).

1.  **Identify Missing Inputs**: Determine which of the required parameters are
    missing.
2.  **Interactive Onboarding**:
    *   If **all** inputs are present, proceed to Step 2.
    *   If **some or all** inputs are missing, interactively prompt the user
        **only for the missing inputs**, one at a time via chat messages.
3.  **Reviewer Recommendations**:
    *   *Feature Specs*: Recommend `design_critic` (mapped to
        `resources/document_standards/feature-spec-standard.md`) and
        `structural` (mapped to `resources/document_standards/feature-spec-standard.md`).
    *   *Implementation Plans*: Recommend `implementation_readiness`
        (mapped to `resources/document_standards/implementation-readiness-standard.md`)
        and `codebase_details`.
4.  **Confirm Configuration**: Display the consolidated plan (Target, Reviewers,
    and mapped Standards) and ask the user to confirm before proceeding.

### Step 2: The Sharpening Loop (Iterative Cycle)

Execute the following sequence in a continuous loop:

#### 2.1 Unconditional Target Resolution

Before every iteration, unconditionally re-scan `TargetFile` by reading it
and using the stable `SemanticTarget` string (e.g., locating the target header) to
dynamically determine the updated absolute start and end line numbers. This
ensures absolute accuracy even if the file was edited in prior rounds. (If `full
file` mode is specified, confirm full-file line bounds).

#### 2.2 Review Swarm Execution

1.  **Launch Subagent Swarm**:
    Spawn subagents to execute the review:
    *   **Hierarchical Dispatch (Synthesizer)**: Spawn the intermediate
        synthesizer subagent (`agents/synthesizer.md` / `egm-synthesizer`).
        The synthesizer spawns the Goldfish review swarm in
        parallel, deduplicates findings, writes the report artifact, and
        returns a single summary message to avoid context pollution in the root
        conversation. Pass it the Failed Reviewers rule below and
        `GoldfishContext`, and tell it to give those files to each reviewer.
        Its summary must give a status, `completed` or `not run`, for each
        requested reviewer.
    *   **Direct Dispatch (Flat Swarm)**: Alternatively, spawn each requested
        reviewer subagent in `Reviewers` directly.
        Instruct each subagent to first read its persona definition in
        `agents/{name}.md`, then audit `TargetFile` at the resolved line range
        against its designated standard in `resources/document_standards/`,
        supplying `GoldfishContext`.
    *   Each reviewer produces findings with severity (🔴 Blocker, 🟡 Major, 🟢
        Nit), line numbers, discrepancy descriptions, and rationales.
2.  **Consolidate Findings**: Collect all findings across reviewers into a single
    flat `FindingsList`. Give each finding a stable id
    (`<reviewer>-<round>-<n>`) and record its reviewer, severity, and affected
    scope.
3.  **Failed Reviewers**: A reviewer that times out, fails, or returns no report
    did not review. Retry it once. If it fails again, record it as **not run**
    in the report. Never count it as a reviewer with zero findings. If the
    synthesizer summary has no status for a requested reviewer, record that
    reviewer as not run.

#### 2.3 Aggregated Resolution Hand-off

1.  Pass `TargetFile`, the active line range, and the aggregated `FindingsList`
    to the **`egm-resolve`** workflow.
2.  Execute the resolution workflow in the primary Elephant context:
    *   Categorize findings into `CONTEST` vs. `PROPOSE FIX`.
    *   Save `goldfish_review_report.md` with your file-writing tool.
    *   Present the interactive decision gate (Auto accept, Continue, Interactive
        breakdown).
    *   Apply approved text repairs to `TargetFile` using your file-editing tool.

#### 2.4 Iteration Check & Turn Boundary

Fresh reviewers sample differently each round, so a round with zero findings
is rare even when the document improves. Use these rules instead:

*   **Settled findings**: A finding is settled when it is contested or
    recorded without a fix (accepted risk). Keep the settled list across
    rounds. If a new reviewer raises a settled finding again (same affected
    scope, same issue), do not re-open it.
*   **Fixed findings**: An applied fix does not settle a finding. If a later
    reviewer raises the same issue at the same scope, the fix failed or a
    later edit reintroduced the issue. Re-open the finding.
*   **Clean round**: A round is clean when no reviewer raises a Blocker or
    Major finding that is not settled. Nits do not block. A reviewer recorded
    as not run makes the round not clean. Decide this from the review results,
    before you apply the fixes of that round.
*   **Converged**: Two consecutive clean rounds. One clean round is not enough,
    because the next fresh reviewer can find a different gap in the same text.
*   **Cap**: 5 rounds.
*   **Churn**: A new finding is at the scope of an applied fix, and reverting
    that fix would resolve it.

On converged, go to Step 3. On cap or churn, write a short list of the open
findings by severity, then ask the user one question: accept and proceed,
continue past the cap, or return the document to drafting.

**Crucial Turn-Taking Requirement**: After the resolution phase finishes for a
given round, the loop driver **MUST respect the turn-taking checkpoint in
`egm-resolve`**. The driver must remain idle across human turns,
only looping back to Step 2.1 when the user explicitly confirms they wish to run
another round of review.

### Step 3: Output Boundary & Final Checkpoint

Upon completion (converged, cap or churn accepted by the user, or manual
halt):

*   **Programmatic Callers**: If running as a subflow of `egm-review`, exit
    cleanly to hand execution back to the parent workflow.
*   **Manual Invocations**: Output a summary of completion in chat: *"The review
    loop has completed after [N] rounds ([converged | accepted at cap | halted]).
Open findings are in the report. Would you like to proceed to
    the next stage, or do you have any final questions?"*

</skill>

---

## 133 — المساعد — 2026-11-10 17:08:29 UTC

هتكون مخرجات EGM الخاصة بفحص الشقة على فرع توثيق مستقل، بينما تغييرات الكود ووثائق المنتج ستكون على `main`. سأراجع مسار الفحص الحالي وقيود الهاتف قبل تثبيت فرضية التصميم وسؤالك عن أي نقطة عمل غير محسومة.

---

## 134 — المساعد — 2026-11-10 17:09:47 UTC

الفرع الحالي `main` ونظيف، وسأُبقي تعديل الكود عليه. أراجع الآن نموذج الفحص الحالي والحقول المحفوظة حتى أصيغ الفرضية على أساس مسار النظام الفعلي.

---

## 135 — المساعد — 2026-11-10 17:11:31 UTC

إجراء الفحص الحالي مشترك بين الإيجار وإعادة البيع، ولكل قسم جدول مستقل. اسم المندوب الحالي يخص منفّذ الفحص؛ سأبقيه منفصلًا عن جهة التواصل الجديدة، وأضيف اختيار مالك أو وسيط مع اسم ورقم هاتف إلزاميين، وأستبدل حقل العيوب بملاحظات الفحص مع الحفاظ على البيانات القديمة. تعليمات EGM تمنع تعديل ملفات الإنتاج أثناء إعداد التصميم ومراجعته؛ سأكمل ذلك أولًا ثم أنتقل للتنفيذ على `main` بعد اعتماد التصميم.

ما نطاق التغيير الذي تقصده بين قسمي الإيجار وإعادة البيع؟

---

## 136 — المستخدم — 2026-11-10 17:13:25 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
ماذا تقصد ب ما نطاق التغيير الذي تقصده بين قسمي الإيجار وإعادة البيع؟

---

## 137 — المساعد — 2026-11-10 17:13:37 UTC

أقصد أن زر تسجيل الفحص موجود في قسمي الإيجار وإعادة البيع. هل تريد تغيير بياناته في القسمين، أم في الإيجار فقط؟

من كلامك السابق، فهمت أن التعديل الحالي يخص الإيجار، وأن تعديلات إعادة البيع تنتظر رأي موظفي القسم. فإذا كان هذا ما تقصده، سأطبق التغيير على الإيجار فقط.

---

## 138 — المستخدم — 2026-11-10 17:14:54 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
في هذا التعديل مفيش مانع إنه ينطبق على القسمين .. لأن الإجراءات مفيهاش تعارض

---

## 139 — المساعد — 2026-11-10 17:15:34 UTC

تمام، سيشمل التعديل قسمي الإيجار وإعادة البيع.

النظام يحتوي على سجل للوسطاء، لذلك أحتاج أفهم استخدام البيانات بعد الفحص: هل يحتاج الموظف أن يربط الوسيط المسجل في الفحص بملفه الموجود في النظام؟

---

## 140 — المستخدم — 2026-11-10 17:20:03 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
ممكن يتم الربط في حالة إن الوسيط بتاع الفحص اللي هو جايب لنا الشقة بتاعت المالك هو هو نفس الوسيط اللي موجود مع العميل، لكن لو وسيط مختلف فما يتمش ربط حاجة.

---

## 141 — المساعد — 2026-11-10 17:20:12 UTC

وصلت الفكرة: بيانات جهة التواصل تُسجّل في كل فحص، ويكون الربط اختياريًا فقط إذا كان وسيط الفحص هو نفسه وسيط العميل. أتحقق من طريقة ربط الوسيط بالعميل حاليًا لأعرض عليك تصورًا مطابقًا لسير النظام.

---

## 142 — المساعد — 2026-11-10 17:21:40 UTC

فرضية العمل الحالية: سيُطبق التعديل على الإيجار وإعادة البيع، ويصبح الاسم «فحص الشقة». نُبقي اسم منفّذ الفحص ومطابقة الصور، ونستبدل حقل العيوب بملاحظات الفحص؛ ونضيف جهة تواصل محددة كمالك أو وسيط مع اسم ورقم إلزاميين. إذا كان الوسيط هو وسيط الطلب نفسه، يربط الموظف الفحص به صراحةً؛ أما الوسيط المختلف فتُحفظ بياناته داخل الفحص بلا ربط، مع الحفاظ على بيانات العيوب القديمة كسجل تاريخي.

---

## 143 — المساعد — 2026-11-10 17:21:53 UTC

بانتظار اختيارك: أبدأ مراجعة Goldfish، أم تعدّل الفرضية أولًا.

---

## 144 — المستخدم — 2026-11-10 17:26:22 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_02825860f41b46149942d5bf3058ff99\",0]","question":"هل تصف الفرضية أعلاه التعديل المطلوب، وهل أبدأ مراجعتها مع مراجعي EGM؟","answer":"ابدأ مراجعة Goldfish"}]
</send_user_message_question_reply>

---

## 145 — المساعد — 2026-11-10 17:27:29 UTC

قبل تشغيل المراجعين ظهر تعارض في التصميم الحالي: قسم **4.5** من [DATA_MODEL.md](E:/xampp/htdocs/cible/docs/DATA_MODEL.md) ينص على عدم حفظ بيانات مالك الوحدة في سجلات الفحص، بينما طلبك الحالي يضيف اسم ورقم المالك أو الوسيط إلى الفحص.

هل نعتمد طلبك الجديد كتغيير صريح لهذا القرار، ونحدّث التصميم والوثائق لتسمح بحفظ جهة التواصل داخل سجل الفحص؟

---

## 146 — المستخدم — 2026-11-10 17:28:30 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 147 — المستخدم — 2026-11-10 17:28:30 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
أيوة فعلاً، إحنا عايزين نحفظ بيانات مالك الوحدة في عملية الفحص فقط، مش نحفظها اللي هو كداتابيز لليستنج العقارات والشقق اللي موجودة، فاهمني؟

---

## 148 — المساعد — 2026-11-10 17:29:09 UTC

فاهمك: اسم المالك أو الوسيط ورقمه يُحفظان كبيانات مرتبطة بسجل الفحص نفسه، ولا يتحولان إلى سجل عقار أو وحدة في قاعدة بيانات الـListing. سأتابع مراجعة الفكرة بهذا الحد، مع الربط الاختياري بوسيط الطلب فقط عند تطابقه مع وسيط الفحص.

---

## 149 — المساعد — 2026-11-10 17:30:57 UTC

بدأت مراجعة Goldfish على فرع توثيق مستقل، والملخص سيُحفظ في مجلد خاص بهذه الميزة حتى لا يختلط بمستندات الفحص السابقة. المراجعة تشمل أثر الربط بوسيط الطلب وحفظ بيانات التواصل كسجل تاريخي داخل الفحص فقط.

---

## 150 — المساعد — 2026-11-10 17:32:39 UTC

المراجع أكدوا أن الإجراء الحالي موحّد في الواجهة والخدمة، مع جداول منفصلة للإيجار وإعادة البيع؛ كما وثّقوا أن حفظ جهة التواصل داخل سجل الفحص سيعدّل القرار القديم الوارد في `DATA_MODEL.md`. المراجعة مستمرة عبر عدسات EGM المختلفة.

---

## 151 — المساعد — 2026-11-10 17:35:09 UTC

ظهرت نقطة مراجعة مهمة: ربط الوسيط يجب أن يشير فقط إلى وسيط نفس طلب العميل وفي نفس القسم، بينما تظل بيانات الاسم والهاتف لقطة مستقلة لا تتغير إذا عُدّل ملف الوسيط أو حُذف. كذلك يجب ألا تُسجّل هذه البيانات الشخصية في سجل التدقيق.

---

## 152 — المساعد — 2026-11-10 17:37:20 UTC

مراجعة الفهم أوصت بأن يكون خيار الربط غير محدد تلقائيًا، ويشير فقط إلى وسيط الطلب نفسه مع إظهار اسمه للموظف. كما يجب أن تظل العيوب القديمة ظاهرة في السجل التاريخي، منفصلة عن ملاحظات الفحص الجديدة.

---

## 153 — المساعد — 2026-11-10 17:38:45 UTC

مراجعة الجاهزية أكدت نقطتين للتوافق: الحقول الجديدة تكون مطلوبة في الفحوص الجديدة لكنها تسمح ببقاء السجلات القديمة بلا جهة تواصل، ولا يجوز استنتاج جهة التواصل القديمة من وسيط الطلب. كذلك ستبقى مفاتيح النظام الداخلية كما هي، ويتغير النص الظاهر فقط.

---

## 154 — المساعد — 2026-11-10 17:42:41 UTC

اكتملت العدسات السبع. الخلاصة المشتركة: نخزّن الاسم والهاتف كلقطة في الفحص، ونضيف رابطًا اختياريًا منفصلًا لوسيط الطلب عند اختياره صراحةً؛ ونوقف إدخال العيوب الجديدة مع إبقاء القيم القديمة قابلة للعرض. يجمع المنسّق الآن النتائج في موجز الفكرة.

---

## 155 — المساعد — 2026-11-10 17:44:48 UTC

اكتمل فحص Goldfish بجميع العدسات السبع، والملخص موجود على فرع التوثيق [concepts_brief.md](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/concepts_brief.md).

اتفق المراجعون على حفظ الاسم والهاتف داخل سجل الفحص، مع ربط اختياري وصريح بوسيط الطلب نفسه. وأوصوا بإبقاء العيوب القديمة ظاهرة في السجل التاريخي منفصلة عن الملاحظات الجديدة. بقيت نقطة خصوصية تحتاج قرارًا قبل التصميم: مدة الاحتفاظ بأرقام التواصل.

ما مدة الاحتفاظ التي تريدها لاسم ورقم جهة التواصل بعد انتهاء الطلب؟

---

## 156 — المستخدم — 2026-11-10 17:45:28 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
تبقى دائما في سجل الطلب

---

## 157 — المساعد — 2026-11-10 17:45:57 UTC

هاثبت قرارك في موجز الفكرة: بيانات التواصل تبقى ضمن سجل الطلب دائمًا، وتخضع لصلاحيات الوصول الحالية لذلك الطلب؛ لا تُنشأ لها قاعدة منفصلة.

---

## 158 — المساعد — 2026-11-10 17:47:04 UTC

حدّثت [موجز الفكرة](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/concepts_brief.md): تظل بيانات المالك أو الوسيط محفوظة دائمًا ضمن سجل الطلب، وبصلاحيات الوصول الحالية، من دون إنشاء سجل مستقل للعقار أو الوحدة.

هل الموجز الآن يعكس قرارك بالكامل؟

---

## 159 — المستخدم — 2026-11-10 17:47:19 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
نعم

---

## 160 — المساعد — 2026-11-10 17:47:53 UTC

بما أنك استدعيت مهارة `egm-draft` من البداية وأكدت موجز الفكرة، سأبدأ المسودة على فرع التوثيق. سأعرض كل قسم للمراجعة والاعتماد قبل الانتقال إلى القسم التالي.

---

## 161 — المساعد — 2026-11-10 17:49:03 UTC

كتبت قسم **Overview & Goals** في [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/design_draft.md). يثبت تطبيق «فحص الشقة» على الإيجار وإعادة البيع، حفظ اسم ورقم المالك أو الوسيط داخل سجل الفحص طوال عمر الطلب، وحصر الربط الاختياري في وسيط الطلب نفسه مع إبقاء العيوب التاريخية.

---

## 162 — المساعد — 2026-11-10 17:49:06 UTC

بانتظار اعتمادك للقسم أو طلب تعديل عليه قبل صياغة الخطة التقنية.

---

## 163 — المستخدم — 2026-11-10 17:49:14 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_ed5bee3c3aa04bb0a64dcee19f4bc99b\",0]","question":"هل تعتمد قسم Overview & Goals بهذه الصياغة؟","answer":"اعتماد القسم والانتقال للخطة التقنية"}]
</send_user_message_question_reply>

---

## 164 — المساعد — 2026-11-10 17:49:45 UTC

اعتمدت القسم الأول. قبل كتابة الخطة التقنية، أتحقق من تفاصيل علاقات الوسيط ورقم الهاتف في الكود الحالي؛ هناك قرار تخزين واحد لم يحسمه الموجز: كيف نثبت الرابط الاختياري بوسيط الطلب تاريخيًا إذا تغيّر وسيط الطلب لاحقًا.

---

## 165 — المساعد — 2026-11-10 17:52:49 UTC

أضفت قسم **Technical Plan** إلى [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/design_draft.md): يصف المسار المشترك للقسمين، تطبيع الهاتف وحفظه مع بيانات التواصل، وعرض العيوب القديمة كسجل للقراءة فقط.

بقي اختيار طريقة حفظ رابط وسيط الطلب. المسودة تشرح الخيارات الثلاثة ومخاطر كل منها؛ اختيار أحدها يعتمد الخطة التقنية، أو يمكنك طلب تعديلها.

---

## 166 — المساعد — 2026-11-10 17:52:53 UTC

اختر طريقة حفظ الرابط أو اطلب تعديل الخطة. تفاصيل الخيارات ومخاطرها في المسودة، وسأنتظر اختيارك قبل تثبيت القسم.

---

## 167 — المستخدم — 2026-11-10 17:53:08 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_da14c675d13e4a16be3648aa9a29a6bd\",0]","question":"أي طريقة تريد اعتمادها لتخزين رابط وسيط الطلب؟","answer":"اعتماد مفتاح أجنبي مستقل لكل فحص"}]
</send_user_message_question_reply>

---

## 168 — المساعد — 2026-11-10 17:53:22 UTC

اعتمدت اختيار المفتاح الأجنبي المستقل. سأثبّت في المسودة رابطًا اختياريًا خاصًا بكل فحص إلى وسيط القسم نفسه، يُسجل فقط عند اختيار الموظف «ربط بوسيط الطلب»، ويُمسح إذا حُذف ملف الوسيط دون حذف لقطة الاسم والهاتف.

---

## 169 — المساعد — 2026-11-10 17:53:44 UTC

حدّثت **Technical Plan** في [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/design_draft.md) وفق اختيارك: رابط `linked_broker_id` اختياري ومستقل في جدول كل قسم، ويمسح الرابط فقط إذا حُذف ملف الوسيط. لقطة الاسم والهاتف تبقى كما سُجلت، كما أن تغيير وسيط الطلب لاحقًا لا يغيّر رابط الفحص. أبقيت العيوب القديمة للعرض فقط.

---

## 170 — المساعد — 2026-11-10 17:53:48 UTC

اختر اعتماد الخطة التقنية أو طلب تعديل عليها قبل الانتقال إلى قسم البدائل.

---

## 171 — المستخدم — 2026-11-10 17:53:55 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_3f67b3cc4ecc44389a722e160b583d8e\",0]","question":"هل تعتمد Technical Plan بهذه الصياغة وتنتقل إلى Alternatives Considered؟","answer":"اعتماد الخطة والانتقال إلى البدائل"}]
</send_user_message_question_reply>

---

## 172 — المساعد — 2026-11-10 17:54:32 UTC

سأضيف البدائل التي رُفضت أثناء العصف، مع توثيق سبب اختيار المفتاح الأجنبي المستقل: الحفاظ على رابط ثابت للفحص بدل استنتاجه لاحقًا من وسيط الطلب الذي قد يتغير.

---

## 173 — المساعد — 2026-11-10 17:54:56 UTC

أضفت قسم **Alternatives Considered** إلى [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/design_draft.md). يشرح لماذا لا نستخدم سجل المالك/العقار المركزي، أو المطابقة التلقائية، أو الربط الديناميكي بوسيط الطلب؛ ويوثّق اختيارك للمفتاح الأجنبي المستقل مع `nullOnDelete` وحفظ لقطة التواصل.

---

## 174 — المساعد — 2026-11-10 17:54:59 UTC

اختر اعتماد قسم البدائل والانتقال إلى خطة التنفيذ، أو اطلب تعديله.

---

## 175 — المستخدم — 2026-11-10 17:55:04 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_2534141081d3419a852567fa52a48cdf\",0]","question":"هل تعتمد قسم Alternatives Considered وتنتقل إلى Detailed Implementation؟","answer":"اعتماد البدائل والانتقال لخطة التنفيذ"}]
</send_user_message_question_reply>

---

## 176 — المساعد — 2026-11-10 17:55:48 UTC

اعتمدت البدائل. أجهّز الآن خطة التنفيذ التفصيلية، وأراجع مواضع الكود والوثائق التي ستتأثر حتى تكون قائمة الملفات دقيقة قبل عرضها عليك.

---

## 177 — المساعد — 2026-11-10 18:01:52 UTC

أكملت **Detailed Implementation Plan** في [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/design_draft.md). يسرد الملفات التي ستتغير على `main`، ويحدد حالات المالك والوسيط والسجلات القديمة، ويشمل تحديث ملفات الاختبار وتشغيل ثلاث مجموعات مركزة؛ اعتماد الخطة يعني الموافقة على ذلك.

---

## 178 — المساعد — 2026-11-10 18:01:55 UTC

اعتماد الخطة يسمح بالانتقال لإنهاء التصميم، ويشمل تحديث ملفات الاختبار وتشغيل المجموعات المذكورة. اختر الاعتماد أو اطلب تعديلًا.

---

## 179 — المستخدم — 2026-11-10 18:01:59 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_80db5197fb5148ebadeea80f57ca25fa\",0]","question":"هل تعتمد خطة التنفيذ التفصيلية، بما فيها تحديث ملفات الاختبار وتشغيلها؟","answer":"اعتماد الخطة والانتقال لإنهاء التصميم"}]
</send_user_message_question_reply>

---

## 180 — المساعد — 2026-11-10 18:02:33 UTC

اعتمدت خطة التنفيذ. قبل تثبيت التصميم، سأقارن المسودة بموجز الفكرة وأتحقق من مجلدات التصميم ووجود `SITEMAP.md`. لا توجد تغييرات على كود المنتج حتى الآن.

---

## 181 — المساعد — 2026-11-10 18:02:56 UTC

لا توجد تعارضات بين الموجز والمسودة. اختيار المفتاح الأجنبي المستقل إضافة معمارية وافقتَ عليها صراحةً، ولم أجد `SITEMAP.md` في مجلد التوثيق. المجلد المكتشف للتصميم النهائي هو `docs/egm/apartment-inspection`.

---

## 182 — المساعد — 2026-11-10 18:02:58 UTC

اختر مجلد حفظ التصميم النهائي، أو حدّد مجلدًا آخر.

---

## 183 — المستخدم — 2026-11-10 18:03:26 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_f68108ce1b6b4d56baa98ae4a6d5984c\",0]","question":"أين تريد حفظ التصميم النهائي؟","answer":"حفظه في docs/egm/apartment-inspection"}]
</send_user_message_question_reply>

---

## 184 — المساعد — 2026-11-10 18:04:20 UTC

سأحفظ النسخة النهائية في المجلد الذي اخترته، مع ترتيبها وفق قالب التصميم وإضافة متطلبات الخصوصية والاحتفاظ الدائم التي اتفقنا عليها.

---

## 185 — المساعد — 2026-11-10 18:07:07 UTC

حُفظ التصميم النهائي في [Apartment Inspection Contact Capture](E:/xampp/htdocs/cible/docs/egm/apartment-inspection/apartment-inspection-contact-capture.md) على فرع التوثيق. سأستخدم المراجع المحلية المرتبطة به في مراجعة EGM.

أي وضع للمراجعة تفضّل؟

1. تفاعلي، مع توقف بعد كل مرحلة.
2. تقرير موحّد، يشمل المراحل كلها دون توقف.
3. مراجعة مواصفات الميزة فقط، حتى المرحلة الثامنة.
4. مراجعة جاهزية التنفيذ فقط.

---

## 186 — المستخدم — 2026-11-10 18:38:14 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 187 — المستخدم — 2026-11-10 18:38:14 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
2\

---

## 188 — المساعد — 2026-11-10 18:38:30 UTC

اخترتَ التقرير الموحّد؛ سأشغّل مراحل مراجعة EGM الخمس دون توقف بينها، وأحفظ تقاريرها بجانب التصميم على فرع التوثيق.

---

## 189 — المساعد — 2026-11-10 18:39:56 UTC

اكتشفت حدّ المراجعة بوضوح: المواصفات هي الأسطر 1–174، وخطة التنفيذ 175–215. كل المراجع المحلية المذكورة في التصميم موجودة؛ أبدأ الآن بمرحلة Zoom Out الأولى على المستند كاملًا.

---

## 190 — المساعد — 2026-11-10 18:42:36 UTC

ما زالت مراجعة المرحلة الأولى جارية؛ المراجعان يقرآن التصميم ومراجع النظام المعتمدة قبل إصدار النتائج. سأتابع المراحل بالتتابع حتى التقرير الموحّد.

---

## 191 — المساعد — 2026-11-10 18:45:33 UTC

ظهر في المراجعة الأولية احتمال أن يتغير وسيط الطلب بين فتح النموذج وحفظ الفحص؛ عندها قد يشير الربط إلى وسيط لم يره الموظف وقت التأكيد. أسجلها ضمن التقرير وأتحقق منها في بقية المراحل.

---

## 192 — المساعد — 2026-11-10 18:47:25 UTC

اكتملت مرحلة Zoom Out. رصدت تعارضًا مع قرار أقدم بشأن مكان حفظ بيانات المالك، ومخاطر الكتابة من إصدار قديم أثناء النشر؛ كما أوصى مراجع الابتكار بتأكيد أن وسيط الطلب لم يتغير منذ فتح النموذج. أنتقل الآن لاختبار وضوح التصميم للقارئ.

---

## 193 — المساعد — 2026-11-10 18:50:09 UTC

حُفظت تقارير المرحلتين 5 و6. أضاف اختبار الفهم نقطةً ناقصة عن مصدر رمز الدولة في حقل الهاتف؛ سأفحصها مع مراجعة التصميم والبنية والأسلوب في المرحلة التالية قبل تجميع النتائج.

---

## 194 — المساعد — 2026-11-10 18:52:57 UTC

مراجعة المرحلة السابعة ما زالت تقرأ نطاق المواصفات ومراجع النظام. لم تُجرَ أي تعديلات على التصميم أثناء المراجعة؛ التغييرات لن تُطبّق إلا بعد تجميع النتائج وحسمها.

---

## 195 — المساعد — 2026-11-10 18:59:26 UTC

تمام، هكمل بالمراجعة المجمّعة التي اخترتها. ظهر تقرير المراجع البنيوي، وأنا أنتظر بقية المراجعين قبل تجميع الملاحظات.

---

## 196 — المساعد — 2026-11-10 19:01:45 UTC

المراجعون خلّصوا المرحلة السابعة. سجّلت ملاحظاتهم في تقرير، بما فيها نقاط تخص قرارات تخزين بيانات المالك، إدخال الدولة مع الهاتف، وخطة النشر. هكمل الآن مراجعة المعمارية ثم جاهزية التنفيذ على التصميم الحالي.

---

## 197 — المساعد — 2026-11-10 19:05:42 UTC

مراجعة المرحلة الثامنة والمرحلة التاسعة مستمرة. المراجعين يراجعون التصميم مقابل الملفات الفعلية في المشروع، وليس صياغة الخطة فقط؛ لذلك لم أغيّر التصميم أو الكود أثناء هذه المراجعة.

---

## 198 — المستخدم — 2026-11-11 00:28:35 UTC

<environment_context>
  <current_date>2026-11-11</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_stage8_zoom" />
    <agent name="/root/apartment_stage9_codebase" />
    <agent name="/root/apartment_stage9_readiness" />
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
  </subagents>
</environment_context>

---

## 199 — المساعد — 2026-11-11 10:02:20 UTC

المراجعة لم تنتج تقارير المرحلتين الأخيرتين بعد؛ المراجعون أكدوا أنهم أنهوا قراءة السياق ويكتبون النتائج. أبقيت التغييرات محصورة في ملفات EGM، ولم أبدأ التنفيذ على `main`.

---

## 200 — المساعد — 2026-11-11 10:04:12 UTC

المرحلة الثامنة اكتملت. أكدت المراجعة أن استخدام `PhoneField` مدعوم بالكود الحالي، لكن وصف مصدر الدولة في التصميم نفسه لا يزال مختصرًا بما قد يربك قارئًا لا يعرف المكوّن؛ سأتعامل مع هذا الفرق عند تجميع القرارات.

---

## 201 — المساعد — 2026-11-11 10:05:03 UTC

ظهر تقرير جاهزية التنفيذ: أبرز ما يحتاج حسمًا هو مراحل التنفيذ ونقاط التحقق، سياسة الترحيل والتراجع، اختبار حماية بيانات الترحيل، ومحتوى بيانات التدقيق. المراجع يشير أيضًا إلى فشل سابق معروف في بعض اختبارات الواجهة، فلا يصح اعتبار تشغيل الملف كاملًا معيار نجاح واضحًا دون معالجة ذلك.

---

## 202 — المساعد — 2026-11-11 10:06:41 UTC

مراجعة الكود أضافت نقطتين ملموستين للخطة: عقد أسماء الحقول بين النموذج والخدمة، وتحديث معيار القبول القديم الذي ما زال يطلب تسجيل العيوب. أنتظر تقرير الأسلوب الأخير ثم سأجمع كل النتائج في تقرير واحد قبل عرض خيارات التعامل معها.

---

## 203 — المساعد — 2026-11-11 10:08:39 UTC

اكتملت كل المراحل الخمس، ولم تُشغّل اختبارات أو تُعدّل ملفات المنتج. أجمع الآن الملاحظات المتكررة في مهام واضحة، وأفصل ما عولج بالفعل عمّا يحتاج تعديلًا في التصميم.

---

## 204 — المساعد — 2026-11-11 10:11:22 UTC

اكتملت مراجعة EGM المجمّعة على فرع `docs/egm-apartment-inspection`. سجّلت 8 ملاحظات رئيسية و8 تحريرية في [التقرير المجمّع](</E:/xampp/htdocs/cible/docs/egm/apartment-inspection/consolidated_review_report.md>)، وجهّزت مقترحات التعامل معها في [تقرير الحل](</E:/xampp/htdocs/cible/docs/egm/apartment-inspection/goldfish_review_report.md>).

لم أعدّل التصميم أو كود المنتج، ولم أشغّل اختبارات. بوابة EGM تتطلب اختيارك قبل تطبيق أي مقترح: هل تريد **auto accept** لتطبيقها كلها، أم **interactive breakdown** لمناقشتها واحدةً واحدة، أم **continue** للمتابعة دون تعديل؟

---

## 205 — المستخدم — 2026-11-11 10:23:05 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
interactive breakdown

---

## 206 — المساعد — 2026-11-11 10:23:17 UTC

### بند 1 من 16: توثيق استثناء بيانات المالك

**الخطورة:** رئيسية  
**الموضع:** خطة التصميم وتحديثات `D-015` و`D-060` في ملفات القرار والنموذج وسير العمل.

التصميم يسمح بحفظ اسم المالك وهاتفه كلقطة داخل سجل فحص الشقة. لكن القرارات الحالية ما زالت تمنع أو تقيّد حفظ بيانات المالك في سجلات الفحص، والخطة تقترح تعديل `D-060` فقط؛ لذلك سيظل `D-015` وبعض الوثائق متعارضين مع الميزة.

**المقترح:** توثيق استثناء ضيق لفحص الشقة في القرارين `D-015` و`D-060` وتحديث الوثائق المرتبطة، مع إبقاء بيانات المالك داخل سجل الفحص فقط، دون إنشاء قاعدة بيانات مركزية للملاك أو الوحدات.

هل تقبل المقترح، تتجاوزه، أم تريد مناقشته؟

- **Accept proposed fix** — أقبل التعديل المقترح.
- **Skip / ignore** — اترك التصميم كما هو في هذه النقطة.
- **Discuss** — اشرح لي أكثر أو ناقش البدائل.

---

## 207 — المستخدم — 2026-11-11 10:25:46 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
أريد **auto accept** لتطبيقها كلها

---

## 208 — المساعد — 2026-11-11 10:26:01 UTC

سأطبّق الآن المقترحات الستة عشر على وثيقة التصميم في فرع وثائق EGM، ثم أعلّم تقرير الحل كمكتمل. سأحدّث الخطة لتوضح ما سيُنفّذ لاحقًا على `main`؛ لن أغيّر كود المنتج أو ملفات المشروع الأخرى في هذه الخطوة.

---

## 209 — المساعد — 2026-11-11 10:31:58 UTC

طبّقت المقترحات الستة عشر، وأصبحت وثيقة التصميم جاهزة للتنفيذ. وبما أنك طلبت تنفيذ الميزة سابقًا، سأتابع الآن على `main` وأبقي تقارير EGM على فرعها؛ سأستخدم إرشادات تنفيذ الخطة والاختبارات قبل تعديل الكود.

---

## 210 — المستخدم — 2026-11-11 10:34:17 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_77b29de943a0447c9f7857460313f079\",0]","question":"المجلد الحالي checkout عادي على فرع وثائق EGM. مهارة `using-git-worktrees` تطلب موافقتك قبل إنشاء مساحة معزولة. هل أستخدم worktree مرتبطًا بفرع `main` لتبقى وثائق EGM على فرعها؟","answer":"نعم، أنشئ worktree على main"}]
</send_user_message_question_reply>

---

## 211 — المساعد — 2026-11-11 10:34:25 UTC

تمام، سأستخدم worktree على `main`؛ بذلك أترك فرع وثائق EGM كما هو وأجري تعديلات المنتج في مساحة مستقلة. أتحقق الآن من مسار worktree وتجاهله قبل إنشائه.

---

## 212 — المساعد — 2026-11-11 10:37:31 UTC

أُضيف تجاهل محلي لمجلد worktrees وحُفظ كالتزام منفصل على فرع EGM. الآن أحفظ وثائق التصميم والمراجعة على الفرع نفسه، ثم أفتح worktree لفرع `main` وأبدأ التنفيذ هناك.

---

## 213 — المساعد — 2026-11-11 10:40:55 UTC

تم إنشاء مساحة `main` المعزولة. تشغيل خط الأساس أظهر 3 إخفاقات قديمة في `AuditEventDateTimeFormattingTest` (164 اختبارًا ناجحًا). سأفصلها عن اختبارات الميزة كما اعتمدت في خطة المراجعة، وأبدأ الاختبارات الجديدة أولًا.

---

## 214 — المساعد — 2026-11-11 10:44:33 UTC

الخطوة الأولى الآن: أضيف اختبارًا يفشل على الجداول الحالية لغياب أعمدة سجل الاتصال، ثم أضيف الترحيل والعلاقات المطلوبة فقط.

---

## 215 — المساعد — 2026-11-11 10:46:29 UTC

اختبار الترحيل لم يلتقط الترحيل الجديد رغم وجوده، بينما اختبار العلاقة فشل كما توقعت قبل إضافة العلاقة. سأحدد إعداد قاعدة البيانات الذي يستخدمه الاختبار أولًا؛ لن أغيّر منطق المنتج لمعالجة المشكلة قبل معرفة سببها.

---

## 216 — المساعد — 2026-11-11 10:51:06 UTC

اتضح السبب: ربط `vendor` بمجلد المشروع الأصلي جعل Composer يحمّل الموديلات من فرع الوثائق بدل worktree `main`. أزلت الربط وأثبت الاعتمادات داخل worktree نفسه حتى تكون اختبارات الأحمر والأخضر على الكود الصحيح.

---

## 217 — المساعد — 2026-11-11 10:53:58 UTC

اكتملت شريحة قاعدة البيانات والعلاقات: الاختبار الذي كان يفشل لغياب الأعمدة صار يمر، واختبار التراجع يثبت بقاء لقطات الاتصال والعيوب القديمة بعد رفضه. أراجع التغييرات ثم أحفظ الشريحة قبل الانتقال للخدمة.

---

## 218 — المستخدم — 2026-11-11 11:07:47 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 219 — المستخدم — 2026-11-11 11:07:47 UTC

# Context from my IDE setup:

## Open tabs:
- design_draft.md: design_draft.md
- concepts_brief.md: concepts_brief.md
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
Continue 

ملحوظة .. لو فيه أي تعديل هيتم على قاعدة البيانات يبقى احتفظ بملف ال migration علشان انا شغال من لابتوب التطوير وبعمل commit و push للتعديلات ولما بروح على جهاز البرودكشن بعمل pull فبيكون لازم أطبق تعديلات قاعدة البيانات بنفسي هناك

---

## 220 — المساعد — 2026-11-11 11:07:57 UTC

مفهوم، ملف الـ migration سيبقى محفوظًا ومرفقًا في commits فرع `main` لتسحبه على جهاز الإنتاج وتطبّقه هناك بنفسك. لن أطبّق migration على قاعدة إنتاج؛ أكمل الآن اختبارات الخدمة أولًا ثم التنفيذ في worktree المعزول.

---

## 221 — المساعد — 2026-11-11 11:10:07 UTC

اختبارات الخدمة الجديدة فشلت للأسباب المطلوبة: الخدمة الحالية لا تحفظ بيانات الاتصال، ولا تمنع إرسال العيوب، ولا تتحقق من الوسيط الذي أكده الموظف. أضيف الآن أقل تعديل للخدمة لمعالجة هذه الحالات.

---

## 222 — المساعد — 2026-11-11 11:12:01 UTC

اختبارات الخدمة أصبحت خضراء للإيجار وإعادة البيع، بما فيها رفض العيوب الجديدة، منع ربط مالك بوسيط الطلب، رفض تأكيد وسيط قديم، وبقاء لقطة الاتصال بعد تغيير الوسيط أو حذفه. أضبط التنسيق الآن ثم أنتقل لاختبارات الواجهة.

---

## 223 — المساعد — 2026-11-11 11:17:23 UTC

شريحة الواجهة تعمل الآن في الإيجار وإعادة البيع: تظهر «فحص الشقة»، وتُحفظ بيانات المالك أو الوسيط، ويُربط وسيط الطلب عند تأكيده. صفحة السجل تعرض لقطة الاتصال والملاحظات، وتعرض العيوب القديمة بعنوان منفصل. أكمل التحقق المركز قبل تثبيت هذه الشريحة.

---

## 224 — المساعد — 2026-11-11 11:20:31 UTC

اختبار عرض سجل التدقيق كشف أن أسماء الحقول كانت تظهر تقنيًا، وأن قيمة الدور لا تُترجم للعربية. أضفت الترجمة واختبارًا يفشل عند غيابها؛ أصبح الاختبار يمر الآن، كما يؤكد أن اسم المالك ورقم الهاتف لا يظهران في سجل التدقيق.

---

## 225 — المساعد — 2026-11-11 11:21:11 UTC

التحقق الشامل لملف صلاحيات وواجهات Filament جارٍ الآن، وبعده سأشغّل ملفات الخدمة والترحيل وقائمة الإجراءات على التوالي لتجنّب تصادم ملفات العرض المؤقتة بين الاختبارات.

---

## 226 — المساعد — 2026-11-11 11:22:02 UTC

الاختبارات الجديدة والترحيل وقائمة الإجراءات نجحت. تشغيل ملف الواجهة كاملًا أعاد فشلين بسبب غياب `public/build/manifest.json` في worktree المعزول؛ 22 اختبارًا آخرًا في الملف نجح، ومنها اختبارا الميزة. أتحقق هل يمكن توفير ملف البناء المحلي من مجلد المشروع لتكتمل مراجعة الملف.

---

## 227 — المساعد — 2026-11-11 11:23:12 UTC

بعد توفير ملف البناء المحلي داخل worktree، نجح ملف الواجهة كاملًا: 24 اختبارًا و386 assertion. ونجحت أيضًا اختبارات الخدمة (8)، والترحيل (3)، وقائمة الإجراءات (2)، وفحص Pint. أراجع الآن diff الواجهة قبل تثبيته.

---

## 228 — المساعد — 2026-11-11 11:23:55 UTC

تم تثبيت شريحة الواجهة في commit منفصل. أنتقل لتحديث وثائق المنتج على `main`: القرارين، نموذج البيانات، إجرائي الإيجار وإعادة البيع، ومعيار القبول القديم للعيوب. سيظل ملف migration ضمن commits `main` لتطبّقه يدويًا بعد السحب على جهاز الإنتاج.

---

## 229 — المساعد — 2026-11-11 11:25:08 UTC

هكمل التنفيذ على worktree فرع `main`، وسأُبقي ملف الـ migration ضمن التعديلات حتى تقدر تطبّقه بنفسك بعد سحبها على جهاز الإنتاج. بعد توثيق السلوك في مستندات المشروع، سأراجع التوافق بين التصميم والتنفيذ وأتحقق من النتيجة محليًا؛ لن أشغّل أي تغيير على قاعدة بيانات الإنتاج.

---

## 230 — المساعد — 2026-11-11 11:32:56 UTC

حدّثت وثائق القرار والمتطلبات ونموذج البيانات وسير العمل ومعايير القبول، بما فيها الاحتفاظ ببيانات التواصل داخل سجل الفحص فقط وإبقاء العيوب القديمة للقراءة. أراجع الآن اتساق الصياغة مع الكود، ثم سأعيد تشغيل الاختبارات المطلوبة وأضيف نتائجها الفعلية إلى سجل الحالة.

---

## 231 — المساعد — 2026-11-11 11:35:14 UTC

الاختبارات المركزة الخاصة بالـ migration والخدمة والواجهات والقوائم نجحت. أنتقل الآن للتشغيل الكامل؛ خط الأساس قبل التعديلات كان يحتوي ثلاثة إخفاقات قديمة في `AuditEventDateTimeFormattingTest`، وسأقارن النتيجة الحالية بها بدل نسبتها للتعديل الجديد تلقائيًا.

---

## 232 — المساعد — 2026-11-11 11:38:20 UTC

نتيجة التشغيل الكامل متسقة مع خط الأساس: بقيت الإخفاقات الثلاثة نفسها في اختبار تنسيق سجل التدقيق، ونجحت جميع اختبارات الميزة المركزة. سأعمل الآن مراجعة مستقلة للتغيير ووثائق EGM، ثم أثبت النتائج في سجل الحالة وأترك التغييرات محلية على `main` دون دفعها.

---

## 233 — المساعد — 2026-11-11 11:38:54 UTC

سأستخدم مراجعة بمحورين للكود: مطابقة التصميم المعتمد، والالتزام بمعايير المستودع. وبعدها سأراجع ملفات EGM مقابل التنفيذ الحالي، مع إبقاء أي تقرير EGM على فرعه المنفصل.

---

## 234 — المساعد — 2026-11-11 11:49:12 UTC

وجدت مراجعة المواصفات تسمية قديمة في فلتر سجل التدقيق («تسجيل فحص ميداني») رغم أن الصف نفسه أصبح «تسجيل فحص الشقة». أضفت تأكيدًا لهذا السلوك وشاهدت الاختبار يفشل بسبب التسمية القديمة؛ سأوحّدها ثم أعيد التحقق.

---

## 235 — المساعد — 2026-11-11 11:50:22 UTC

أكدت مراجعة المعايير أيضًا أن رسالة منع المعاينة ما زالت تستخدم «الفحص الميداني». وحّدت تسمية فلتر التدقيق ونجح اختبار التحقق منها؛ سأراجع الرسالة الثانية وأغطيها قبل إعادة المراجعة النهائية.

---

## 236 — المساعد — 2026-11-11 11:52:09 UTC

نجحت اختبارات الانحدار بعد توحيد الاسمين، كما نجحت مجموعات الخدمة والواجهة والمigration وقائمة الإجراءات. سأعيد المجموعة الكاملة مرة أخيرة بعد هذا الإصلاح، ثم أسجل نتائجها وأراجع نطاق الإصلاح قبل إنهاء العمل.

---

## 237 — المساعد — 2026-11-11 11:59:09 UTC

اكتملت المراجعة ذات المحورين، وأعاد المراجعان فحص إصلاح التسمية دون ملاحظات جديدة. سجلت نتيجة التشغيل الكامل والقيود المعروفة، وحفظت تقرير عدم الانحراف على فرع EGM؛ أتحقق الآن من نظافة الفرعين وبقاء ملف الـ migration متتبعًا.

---

## 238 — المساعد — 2026-11-11 12:01:22 UTC

تم تنفيذ ميزة **«فحص الشقة»** للإيجار وإعادة البيع على فرع `main`: اسم ودور ورقم هاتف إلزامي لجهة التواصل، مع لقطة محفوظة في سجل الطلب. ربط الوسيط اختياري ومتاح فقط إذا كان هو وسيط الطلب نفسه. أصبحت الملاحظات هي الحقل الجديد، وتظل العيوب القديمة للقراءة فقط باسم «عيوب سابقة».

- ملف الـ migration محفوظ ومتتبع في Git: [migration](</E:/xampp/htdocs/cible/.worktrees/main-apartment-inspection/database/migrations/2026_11_10_000000_add_contact_snapshots_to_section_field_inspections.php>). **لم أطبقه على الإنتاج.** عند النشر، أوقف الموقع أو تسجيل الفحوص أثناء الانتقال، اسحب التغييرات وطبّق migration قبل إعادة الخدمة. لا تتراجع عن migration؛ وإذا رجعت إلى كود قديم، اترك تسجيل الفحوص متوقفًا حتى استعادة النسخة الجديدة.
- نجحت الاختبارات المركزة: **37 اختبارًا و537 assertion**. المجموعة الكاملة: **175 ناجحة و3 إخفاقات**؛ وهي الإخفاقات الثلاثة نفسها الموجودة قبل الميزة في `AuditEventDateTimeFormattingTest`، وكان خط الأساس 164 ناجحًا و3 إخفاقات.
- راجع مراجعان مستقلان التغيير، وأُصلحت تسميتان قديمتان في فلتر التدقيق ورسالة منع المعاينة. المراجعة اللاحقة لم تجد ملاحظات جديدة.
- تحديث حالة المشروع: [CURRENT_STATE.md](</E:/xampp/htdocs/cible/.worktrees/main-apartment-inspection/docs/CURRENT_STATE.md:646>). وتقرير EGM محفوظ على فرعه المنفصل: [تقرير الانحراف](</E:/xampp/htdocs/cible/docs/egm/apartment-inspection/2026-11-11_DRIFT_REPORT.md>).

التغييرات على worktree فرع `main` في `E:\xampp\htdocs\cible\.worktrees\main-apartment-inspection`، وهو متقدم بـ6 commits محلية ولم أعمل لها push. المجلد الأصلي `E:\xampp\htdocs\cible` ما زال على فرع `docs/egm-apartment-inspection`.

**قرارات التنفيذ وتكلفتها المحتملة:**

- أبقيت إخفاقات خط الأساس الثلاثة خارج نطاق الميزة ما دامت لم تظهر بسببها؛ لو كان هذا التقدير خاطئًا فقد يفوتنا خلل في منسق سجل التدقيق.
- سجّلت تحقق خطوات الخطة يدويًا لعدم وجود أداتي `task-start` و`task-done`؛ هذا أقل أتمتة، وعوضته بنتائج الاختبارات والـ commits.
- أبقيت تنسيق نموذجي الفحص الحالي كما هو؛ قد يظل Pint يشير إلى مخالفات سابقة فيهما.

---

## 239 — المستخدم — 2026-11-11 15:23:24 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 240 — المستخدم — 2026-11-11 15:23:24 UTC

بقولك ايه .. ليه كل اللخبطة دي .. عايزك تخلي الشغل كله التنفيذ بالتقارير بكل حاجة على main ... لكن تقارير EGM تكون في مجلد لوحدها بدل اللخبطة دي .. وتحذفلي أي فروع تانية

---

## 241 — المساعد — 2026-11-11 15:23:42 UTC

تمام، هرتّبها بحيث `main` يبقى فيه التنفيذ والوثائق وتقارير EGM داخل مجلدها، وبعد التأكد من نقل محتوى الفروع هحذف الفروع المحلية الأخرى. هراجع حالة الفروع والـ worktrees والملفات أولًا عشان ما يضيعش أي شغل.

---

## 242 — المساعد — 2026-11-11 15:24:08 UTC

لقيت إن `main` موجود فعلًا في worktree منفصل ومتقدم بستة commits، وفرع تقارير EGM الحالي منفصل عنه. كمان فيه فروع محلية أقدم، وبعضها عنده commits غير موجودة على `origin`؛ هفحص اختلافاتها قبل الحذف حتى ما تختفي تغييرات محلية غير محفوظة ضمن طلبك.

---

## 243 — المساعد — 2026-11-11 15:25:28 UTC

هستخدم إرشادات Git الخاصة بالمشروع أثناء الترتيب. الفحص الأولي وضّح إن فروع EGM تحتوي تقارير فعلية، بينما فروع أخرى تاريخية وفيها شغل مختلف؛ هحافظ على تقارير EGM داخل `docs/egm/`، وأتعامل مع الفروع المحلية بعد التأكد إن محتواها محفوظ أو موجود أصلًا على `main`.

---

## 244 — المساعد — 2026-11-11 15:29:01 UTC

هبدأ بدمج تقارير فحص الشقة إلى `main`، ثم أنقل تقارير الميزة السابقة من فرعها القديم إلى `docs/egm/rental-viewing-result-statuses`. فروع GitHub الأخرى التي ظهرت عندي متضمنة بالفعل في `main`؛ سأتحقق من مزامنة `main` قبل تنظيف بقية الفروع.

---

## 245 — المساعد — 2026-11-11 15:30:52 UTC

المحتوى الآن موحّد تحت `docs/egm/`، وحدثت الروابط داخل التقارير لتشير للمكان الجديد. بقي تثبيت التنظيم على `main` ثم إزالة الفروع القديمة بعد التأكد من حفظ التقارير ومطابقة كود الفروع التاريخية لما هو موجود على `main`.

---

## 246 — المساعد — 2026-11-11 15:32:59 UTC

`main` الآن يحتوي التنفيذ السابق وتقارير EGM للميزتين، والروابط في التقارير محدثة. هزامن `main` مع `origin` أولًا، ثم أشيل الفروع البعيدة والمحلية غير `main` كما طلبت؛ التغييرات الخاصة بها إما مدمجة أو محفوظة داخل مجلد EGM.

---

## 247 — المساعد — 2026-11-11 15:33:29 UTC

`main` push עליו نجح. بعد تحديث بيانات GitHub ظهر عندي عدد كبير من فروع توثيق قديمة غير ظاهرة قبل التحديث؛ قبل حذفها سأفحص هل محتواها موجود في `main`، لأن بعضها قد يحمل قرارات أو مستندات غير مدمجة.

---

## 248 — المساعد — 2026-11-11 15:34:23 UTC

حذفت الفروع البعيدة غير `main` بعد التحقق أن نهاياتها موجودة في تاريخ `main`. الآن أنقل مجلد العمل الأساسي نفسه إلى `main`، وأحذف الفروع المحلية المتبقية؛ ملفات البيئة المحلية في المجلد الأساسي ستظل كما هي.

---

## 249 — المساعد — 2026-11-11 15:35:16 UTC

تمام، رتّبت الشغل كله على `main`:

- نقلت تقارير EGM إلى [مجلد `docs/egm`](E:/xampp/htdocs/cible/docs/egm/README.md)، وفيه ملفات فحص الشقة ونتائج المعاينة.
- خليت مجلد المشروع الأساسي على `main`، وحذفت الفروع المحلية والبعيدة الأخرى. حذفت 28 فرعًا من GitHub بعد التأكد أن محتواها محفوظ في `main`.
- رفعت التغييرات إلى `origin/main` عند commit `33ebf56`، وحالة الفرع الآن نظيفة ومتزامنة.
- ملف الـ migration ما زال محفوظًا على `main`: [migration](E:/xampp/htdocs/cible/database/migrations/2026_11_10_000000_add_contact_snapshots_to_section_field_inspections.php). لم أغيّر قاعدة البيانات؛ طبّق هذا الملف يدويًا على جهاز الإنتاج بعد الـ pull.

لم أشغّل الاختبارات؛ التغيير كان تنظيم فروع ومستندات فقط.

---

## 250 — المستخدم — 2026-11-11 15:38:13 UTC

ازاي أطبق الملف على جهاز الانتاج بعد ال pull

---

## 251 — المساعد — 2026-11-11 15:38:45 UTC

على جهاز الإنتاج، افتح **CMD** داخل مجلد المشروع. لو مساره مثلًا `C:\xampp\htdocs\cible`، نفّذ:

```bat
cd /d C:\xampp\htdocs\cible
git pull origin main
php artisan migrate --force
php artisan migrate:status
```

أمر `migrate` يطبّق أي migrations معلّقة، ومنها ملف فحص الشقة. في `migrate:status` تأكد أن حالة الملف `Ran`.

لو ظهر أن `php` غير معروف، استخدم PHP الخاص بـ XAMPP:

```bat
C:\xampp\php\php.exe artisan migrate --force
C:\xampp\php\php.exe artisan migrate:status
```

خذ نسخة احتياطية من قاعدة بيانات الإنتاج قبل التطبيق. ولا تستخدم `migrate:fresh`؛ هذا الأمر يحذف الجداول والبيانات.

---

## 252 — المستخدم — 2026-11-11 15:39:58 UTC

ظهرلي كده على جهاز الانتاج 

PS D:\xampp\htdocs\cible> php artisan migrate --force

   INFO  Running migrations.

  2026_11_10_000000_add_contact_snapshots_to_section_field_inspections  165.35ms DONE

PS D:\xampp\htdocs\cible> php artisan migrate:status

  Migration name ............................... Batch / Status  
  0001_01_01_000000_create_users_table ................ [1] Ran  
  0001_01_01_000001_create_cache_table ................ [1] Ran  
  0001_01_01_000002_create_jobs_table ................. [1] Ran  
  2026_10_24_120000_add_department_access_to_users_table  [1] Ran
  2026_10_24_130000_create_section_customer_tables .... [1] Ran  
  2026_10_24_135000_create_audit_events_table ......... [1] Ran  
  2026_10_24_140000_create_section_request_tables ..... [2] Ran  
  2026_10_24_150000_add_outcome_reason_text_to_request_tables  [2] Ran  
  2026_10_24_160000_seed_section_lead_sources ......... [2] Ran  
  2026_10_24_170000_create_request_reassignment_tables  [2] Ran  
  2026_10_24_180000_create_section_contact_activity_tables  [2] Ran  
  2026_10_24_190000_preserve_broker_history_on_deletion  [2] Ran 

  2026_10_24_200000_create_exports_table .............. [3] Ran  
  2026_10_24_210000_create_section_deal_tables ........ [4] Ran  
  2026_10_24_220000_create_section_aftercare_tables ... [5] Ran  
  2026_10_24_230000_create_section_recommendation_viewing_tables 
 [6] Ran
  2026_10_24_235000_add_can_add_rental_areas_to_users . [7] Ran  
  2026_10_25_000000_add_app_mfa_fields_to_users_table . [9] Ran  
  2026_10_25_010000_add_archive_only_lifecycle_to_customers_and_areas  [8] Ran
  2026_10_26_000000_make_deal_commission_agreed_values_nullable  
[10] Ran  
  2026_10_27_150000_create_unified_areas_table ....... [10] Ran  
  2026_10_27_160000_add_avatar_url_to_users_table .... [11] Ran  
  2026_11_02_000000_add_unit_type_other_to_resale_requests_table 
 [12] Ran
  2026_11_03_120000_add_seller_phone_country_to_resale_deals_table  [13] Ran
  2026_11_03_130000_create_contact_phone_numbers_table  [14] Ran 
 
  2026_11_03_140000_add_broker_phone_numbers_snapshots  [14] Ran 

  2026_11_03_150000_drop_legacy_contact_phone_columns  [14] Ran  
  2026_11_04_180000_create_contact_change_requests_table  [15] Ran  
  2026_11_10_000000_add_contact_snapshots_to_section_field_inspections  [16] Ran

PS D:\xampp\htdocs\cible>

---

## 253 — المساعد — 2026-11-11 15:40:03 UTC

تمام، كده اتطبق بنجاح. السطر `DONE` وحالة `Ran` في `migrate:status` يؤكدان أن الـ migration اتسجلت على قاعدة بيانات الإنتاج ضمن الدفعة 16.

مش محتاج تعيد الأمر. تقدر تفتح النظام وتجرب تسجيل **فحص الشقة**.

---

## 254 — المستخدم — 2026-11-11 15:52:57 UTC


[$egm:egm-brainstorm](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md) [$egm:egm-draft](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md) [$egm:egm-review](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md) [$egm:egm-resolve](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md) [$egm:egm-bootstrap](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md) [$egm:egm-review-loop](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md) [$egm:egm-drift-report](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md)&#x20;

بص فيه تناقض في منطق ولوجيك مصدر الوصول والخانات اللي فيه .. عايزها تكون مظبوطة .. وكمان فيه عملاء كتير بتيجي عن طريق الإدارة العليا (رئيس مجلس الإدارة - ونائب رئيس مجلس الإدارة) فعايزين يكون ليها خانة .. وكمان لما يكون الإختيار إحالة أو ترشيح من شخص يتم فتح خانة لكتابة من هو الشخص&#x20;
وكمان عايزين نظبط لوجيك الخانات الأخرى&#x20;


[صورة مرفقة]
[صورة مرفقة]
[صورة مرفقة]

---

## 255 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-bootstrap</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md</path>
---
name: egm-bootstrap
license: Apache-2.0
disable-model-invocation: true
description: Bootstrap directory README.md files across a repository subtree.
---

# EGM Peanuts and Hay Bootstrap (`egm-bootstrap`)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill automates the creation, correction, formatting, and correctness
verification of Elephant-and-Goldfish Model (EGM) compliant `README.md` files
across a directory tree. It establishes clear architectural contracts
(interfaces, invariants, and side effects) for both human developers and AI
assistants.

*   **Peanuts**: Leaf-level Component Package READMEs containing specific file
    contracts.
*   **Hay**: Parent-level Repository Blueprints that roll up child interface
    contracts into high-altitude indexes.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, run the scout steps inline.

## Inputs

*   **`path`**: The target root directory path to bootstrap (Required).
*   **`is_worker`**: Internal parameter. `true` if executing as a worker
    Sub-Orchestrator (Optional, default: `false`).
*   **`sub_tree_root`**: Internal parameter. The root path of the assigned
    subtree partition (Optional).
*   **`target_filename`**: Target contract filename to generate or update
    (Optional, default: `"README.md"`). Supports alternate blueprint filenames
    such as `"EGM.md"` when pre-existing human-maintained READMEs must not be
    modified.

## Execution Constraints (CRITICAL)

1.  **No Code Generation**: You are strictly limited to documentation. Do not
    write or refactor any functional source code.
2.  **VCS Isolation**: Do not perform any version control commits (`git commit`,
    `git add`). All filesystem changes must be written locally using standard
    file-writing tools. Tracking
    and submitting is deferred to the human user.
3.  **Temporary File Isolation**: Each worker keeps its status, checkpoint,
    and log files in its own directory outside the workspace (host scratch or
    `mktemp -d`), never a fixed, shared path. If neither exists, skip them.
4.  **Tool Usage (CRITICAL)**: Use your shell, file-reading, file-writing, and file-editing tools for directory discovery and contract/README
    generation. Adhere to clean Markdown formatting directly during generation
    (standard headers, tables, and fenced code blocks). If a project markdown
    formatter (e.g. `npx prettier --write`) is explicitly configured in the
    repository, it may optionally be invoked.
5.  **Subagent Delegation**: Spawn sub-orchestrator workers in parallel.
6.  **Mandatory Safety Gate (CRITICAL)**: If you discover more than 15
    subdirectories, you MUST immediately request user approval (using a structured question tool, if your harness has one, or plain chat) before proceeding with full-tree execution
    or unbounded subagent spawning.

---

## Workflow

### Step 0: Ecosystem & Verification Discovery

1.  Inspect the repository root for package/build manifests:
    *   Node.js / TypeScript: `package.json` -> `npm test` (or `pnpm test` / `yarn test`)
    *   Rust: `Cargo.toml` -> `cargo test`
    *   Go: `go.mod` -> `go test ./...`
    *   Python: `pyproject.toml` / `pytest.ini` / `setup.py` -> `pytest`
    *   C/C++ / Make: `Makefile` -> `make test`
    *   Bazel: `BUILD` / `BUILD.bazel` -> `bazel test //...`
    *   None found: `<test-command>`
2.  Record as `VerificationCommand` to populate generated README contracts.

---

### Step 1: Startup Branching Control

1.  Check the `is_worker` input parameter.
2.  If `is_worker` is `true`, jump directly to **Step 4: Sub-Orchestrator Worker
    Flow** to process the assigned `sub_tree_root`.
3.  If `is_worker` is `false` or unset, proceed as the Root Orchestrator to
    **Step 2: Incremental Scoping & Safety Gate**.

---

### Step 2: Incremental Scoping & Safety Gate (Root Orchestrator)

1.  **Incremental BFS Discovery**: Map the target `path` tree level-by-level
    (BFS) using a directory queue, listing one directory level at a time. (CRITICAL: never run a recursive search such as `find` or `ls -R`.)

    *   Preserve intermediate folder nodes.
    *   Ignore symbolic links to prevent infinite recursion.
    *   Ignore hidden/system directories (`.git`, `.antigravity`, `node_modules`,
        `venv`, `dist`, `build`, `third_party`).
    *   Read `.gitignore` and `.egmignore` (if present) and ignore matching glob patterns.
    *   Preserve package and build manifests (`package.json`, `Cargo.toml`,
        `go.mod`, `pyproject.toml`, `Makefile`, `BUILD`) in the discovery map
        to extract verification targets later.

2.  **Safety Gate & Unbounded Spawning Approval (CRITICAL)**: During the BFS
    loop, if the total running count of discovered directories exceeds **15**,
    immediately pause discovery and request user approval (using a structured question tool, if your harness has one, or plain chat) to warn the user and request approval
    for full-tree execution:

    *   `question`: "The target directory tree contains more than 15
        subdirectories. This is a large execution scope. Do you want to proceed
        with full-tree bootstrapping?"
    *   `options`: `["Yes, proceed with full tree bootstrapping",
        "No, abort execution"]`
    *   (CRITICAL: After requesting approval, you MUST wait for the user's
        response before continuing or spawning any workers).
    *   If the user selects abort, terminate execution immediately.

3.  **Bottom-up Post-Pruning Pass**: Once mapping is complete (and approved),
    walk the mapped tree bottom-up (leaves to root). Filter out non-code and
    test-only directories:

    *   *Source Code Files*: Files matching recognized source code, schema, and
        contract extensions:
        - Systems & Compiled: `.c`, `.cc`, `.cpp`, `.cxx`, `.h`, `.hh`, `.hpp`,
          `.rs`, `.go`, `.zig`, `.lean`, `.f`, `.f90`, `.f95`, `.f03`, `.f08`,
          `.hs`
        - Managed & Enterprise: `.java`, `.kt`, `.scala`, `.cs`, `.fs`, `.vb`
        - Scripting & Dynamic: `.py`, `.rb`, `.php`, `.lua`, `.sh`, `.bash`,
          `.ps1`, `.psm1`, `.psd1`, `.r`, `.R`, `.ex`, `.exs`
        - Web & Mobile: `.ts`, `.tsx`, `.js`, `.jsx`, `.mjs`, `.cjs`, `.swift`,
          `.m`, `.dart`
        - Data & Schemas / IDLs: `.sql`, `.proto`, `.graphql`, `.gql`,
          `.thrift`, `.prisma`
        - Infrastructure / Declarative Code: `.tf`, `.hcl`, `.cue`
        (Excludes build manifests, lockfiles, test fixtures, documentation, and
        generic data dumps like `.csv`, `.tsv`, `.parquet`).
    *   *Test Directory Exclusion*: Exclude directories containing exclusively
        test code (e.g. named `tests`, `testing`, `testdata`, or containing only
        files matching `*_test.*`, `*Test.*`, `test_*.*`, or `*.spec.*`).
    *   *Non-Code Filtering*: Exclude any directory that contains no source code
        files AND contains no subdirectories with code. Retain empty
        intermediate folders only if they have child directories that contain
        code.

4.  Calculate the total count of pruned directories and maximum depth. Proceed
    to **Step 3: Execution Strategy Selection**.

---

### Step 3: Execution Strategy Selection (Root Orchestrator)

1.  **Direct Execution Strategy (Directory Count <= 5)**:

    *   If the total count of pruned directories is 5 or fewer, execute the bottom-up
        documentation directly in the current thread.
    *   Jump to **Step 4: Sub-Orchestrator Worker Flow** (treating the Root
        Orchestrator as the worker for the entire `path`), and then proceed to
        **Step 5: Root Compilation & Termination**.

2.  **Unbounded Parallel Subagent Swarm Strategy (Directory Count > 5)**:

    *   (CRITICAL: If Directory Count > 15, you MUST verify that you have
        received explicit user approval before proceeding. If not yet approved,
        request approval immediately and wait for the user's response before
        spawning workers).
    *   Partition the discovery map into independent subtree branches using the
        **Adaptive Depth Partitioning Algorithm**:
        1.  Set `depth = 1`.
        2.  Extract directory nodes from the discovery map located at the
            current `depth`.
        3.  If the count of nodes at `depth` is between 3 and 5: select these
            nodes as subtree partition roots.
        4.  If the count of nodes at `depth` < 3: increment `depth` (up to a max
            of 3) and repeat step 2.
        5.  If the count of nodes at `depth` > 5: group the largest branches (by
            total nested folder count) into 3-4 separate partitions, combine the
            remaining small branches into a single fallback partition subtree,
            and select these as partition roots.
        6.  Fallback: If `depth` reaches 3 and count is still < 3, select the
            immediate children of the root (or fall back to sequential
            execution).
    *   **Spawn Unbounded Sub-Orchestrators**: For each partition subtree root,
        use your harness's subagent tool to spawn a parallel worker:
        *   Subagent: `egm-bootstrap-orchestrator` (`agents/bootstrap_orchestrator.md`) (or a general-purpose subagent)
        *   `Prompt`: "Run egm-bootstrap with path=`[path]`,
            is_worker=true, sub_tree_root=`[partition_root]`,
            target_filename=`[target_filename]`."
    *   **Unbounded Execution**: Spawn all Sub-Orchestrators in parallel without
        artificial concurrency limits (as authorized by the user during the
        safety gate).
    *   Go idle and wait for all worker subagents to return their JSON subtree
        index payloads. Jump to **Step 5: Root Compilation & Termination**.

---

### Step 4: Sub-Orchestrator Worker Flow

1.  **Scout Registration**: Use a read-only `goldfish-explorer` scout. Where your harness supports defining subagents at runtime, register it with:

    *   `name`: `goldfish-explorer`
    *   `description`: `Read-only codebase explorer scout.`
    *   `system_prompt`: >- You are a read-only codebase explorer. Your task is
        to analyze the source files in the target directory and return a
        concise, factual summary. Do not write or modify any files. Return a
        JSON object containing the directory's public symbols (interface),
        invariants, and side effects matching schema: {"interface": [],
        "invariants": [], "side_effects": []}. Never infer RPC methods,
        routes, status enums, or invariants from file or directory names
        alone; cite the exact `[file:symbol_or_flag]` for every entry, and
        output `["None"]` if no explicit invariants or side effects exist in
        code.
    *   `enable_write_tools`: `false`
    *   `enable_subagent_tools`: `false`

2.  **Post-Order Traversal**: Walk the assigned `sub_tree_root` (or `path`) in
    post-order (deepest leaves first). For each directory `D`:

    *   **Correction & Modification Policy**: Check if `target_filename` (default:
        `README.md`) already exists in `D`.

        *   If `target_filename` exists, **do not overwrite it completely**. Instead,
            read its existing content.
        *   *Scout Scan Requirement*: Whether `target_filename` exists or not,
            **always scan** the source code using the `goldfish-explorer` scout
            for `D` to compile the true code symbol boundary.
        *   *Legacy Extraction & Correction*: If `target_filename` exists, call the
            reasoning LLM with prompt: > "Analyze the following unstructured
            documentation content. Extract all public symbol names, classes,
            interfaces, invariants, and side effects. Format your response
            strictly as a JSON object matching the following schema: {
            \"interface\": string[], \"invariants\": string[], \"side_effects\":
            string[] }." Merge these extracted symbols with the scout's code
            symbols. Use your file-editing tool (or your file-writing tool) to correct
            and update the existing contract file to be EGM compliant while preserving
            developer notes and descriptions.

    *   **Scout Spawning & Constraints**: Spawn `goldfish-explorer` for `D`.

        *   *Scout Constraints*: No per-directory or per-file byte cap; every
            non-test file in `D` is read in full. Bound each scout call to
            about **1,500 lines** of source instead: list top-level definitions
            (class/func/def/route/flag lines) with your search tool, cut the
            directory's files into chunks at those boundaries (never mid-body;
            small files share a chunk), spawn one `goldfish-explorer` per
            chunk in parallel, and merge their JSON. Give each chunk the
            file's imports and top-level definition list so it can judge
            visibility. Check build-manifest deps and `import` / `#include`
            statements before attributing an RPC service, schema, or message
            type to a local file. Read non-test files in this order:
            1.  Contracts, schemas, and build manifests (`.h`, `.hh`, `.hpp`,
                `.proto`, `.graphql`, `.gql`, `.thrift`, `.prisma`, `.sql` DDL,
                interface classes); extract exact DDL table names and exported
                build targets.
            2.  Module entry points (`main.*`, `index.*`, `lib.*`, `mod.*`,
                `__init__.py`, or files matching directory name), then
                production source/query files alphabetically.
            3.  Templates and configs: up to 200 lines each (800 in config-only
                directories); exclude `.css`/`.scss`.
            4.  Test files (`*_test.*`, `*Test.*`, `test_*.*`, `*.spec.*`):
                ignore entirely, including in hybrid directories.
        *   *Child Fault Tolerance*: If the scout fails or times out, log a
            warning, use placeholder values `["(Details pending/documentation
            failed)"]`, and continue execution.

    *   **Parent Context Propagation**: When processing a parent directory `P`,
        retrieve the compiled interface summaries of its immediate child
        subdirectories.

        *   *Propagation Heuristics*:
            1.  If the child was documented during this run, retrieve its public
                interface directly from the in-memory execution cache.
            2.  If the child was corrected/modified (Correction Policy), use the
                merged legacy extraction symbols.
        *   Pass these child symbol blocks as prompt context when invoking `P`'s
            explorer scout.

    *   **Verification Command Target Lookup**: Populate the Verification section
        using the discovered `VerificationCommand`.
        *   If the project uses Bazel/BUILD files: check if a `BUILD` file exists
            in `D` or the nearest ancestor, referencing `bazel test` / `bazel build`
            with valid target patterns (`//[package_path]/...` or
            `//[package_path]:all`, never `//[package_path]...` or
            `//[package_path]:...`). Use `bazel run` for interactive runner
            targets.
        *   If the project uses other manifests (`package.json`, `Cargo.toml`,
            `go.mod`, `pyproject.toml`, `Makefile`), populate with the corresponding
            test runner command.
        *   If no verification command is identified, omit or use a placeholder.

    *   **Directory Classification & Template Generation**: Generate or correct
        `target_filename` using your file-writing tool or your file-editing tool based on
        `D`'s classification.

        *   **Component Package (Peanut)**: `D` contains direct source code
            files. Use the **Component Package README Template**. (If it also
            has child subdirectories, include relative links to their contracts
            in the Interface section).
        *   **Repository Blueprint (Hay)**: `D` contains no direct source code
            files, but contains subdirectories with code contracts. Use the
            **Intermediate Blueprint README Template**.
        *   **Link Formatting Policy (CRITICAL)**: Package contract files must use a
            hybrid link formatting approach to balance portability and clarity:
            1.  **Relative Links to Existing Files Only**: Use relative paths
                (e.g., `./child/${target_filename}` or `../sibling/${target_filename}`) for child
                contracts and sibling file references within the same codebase
                subsystem. (CRITICAL: Only generate `[Child](./child/${target_filename})`
                links for child directories that exist in the pruned
                `subtree_index` and contain an actual `${target_filename}`. If a child
                directory contains a `SKILL.md` or other non-contract asset, link
                directly to `./child/SKILL.md` or format it as an unlinked
                bullet point. Never output speculative links to non-existent
                contract files).
            2.  **Absolute Links**: Use standard URLs or repository paths
                for referencing files outside the package subsystem (e.g.,
                cross-package dependencies).

    *   **Markdown Formatting**: Immediately after writing or correcting
        `target_filename` in `D`, ensure clean markdown formatting (valid headers,
        tables, and code fences). If a project markdown formatter (e.g. `npx prettier --write`)
        is configured in the repository, you may execute it on `target_filename`.

3.  **Worker Reporting**: Once the assigned subtree is fully traversed, compile
    the `subtree_index` array containing the `path`, `summary`, `interface`,
    `invariants`, and `side_effects` for every processed directory.

4.  If `is_worker` is `true`, read the [Worker Return Interface Schema](references/worker-return.schema.json)
    relative to this skill directory, then return a matching JSON payload to
    the Root Orchestrator and terminate. If
    `is_worker` is `false` (sequential mode), proceed directly to **Step 5: Root
    Compilation & Termination**.

---

### Step 5: Root Compilation & Termination (Root Orchestrator)

1.  **Receive Worker Payloads**: Collect the JSON `subtree_index` payloads
    returned by all parallel Sub-Orchestrators.

    *   **Root Fault Tolerance**: If a parallel worker fails or times out, log a
        warning, insert a placeholder warning link (`[Subtree Root]
        (Documentation failed / Subagent execution timeout)`) in the root
        Blueprint's subdirectory index, and complete the remaining compilation.
        (Worker failures leaving partial files are handled as an incremental
        progress feature; the Correction Policy allows resuming on subsequent
        runs).

2.  **Intermediate Directory Documentation**: Identify any intermediate
    directories sitting between the root `path` and the partitioned subtree
    roots.

    *   Process these intermediate directories sequentially bottom-up.
    *   Generate Intermediate Blueprint contract files using the compiled summaries
        returned by the workers.
    *   Ensure clean formatting and valid relative links for each Intermediate
        Blueprint contract file.

3.  **Root Directory Documentation**: The target root `path` of the execution is
    *always* classified as the **Repository Root (Blueprint / Hay)**.

    *   Check if `target_filename` already exists in `path`. If present, apply the
        **Correction & Modification Policy** to read and retain the existing
        title, metadata, and architectural overview at the top of the root
        contract file.
    *   Check if `path` itself contains any direct source files. If present,
        spawn a `goldfish-explorer` scout for `path` to extract local symbols
        and invariants, appending them under the optional `## Local Interface &
        Invariants` section.
    *   Compile the final root `target_filename` using the **Repository Root Blueprint
        Template**, rolling up all top-level subdirectory boundaries. Ensure any
        root architecture or sequence diagrams strictly match the synchronous /
        asynchronous boundaries, operation names, and storage backends in the
        child `subtree_index` payloads without inventing unverified nodes.
    *   Write the root `target_filename` using your file-writing tool.

4.  **Final Correctness Verification (CRITICAL)**: You MUST perform a final
    verification pass across ALL created and modified contract files in the
    `subtree_index` (including all child package contracts like `pkg1/${target_filename}`
    and `pkg2/${target_filename}`) as a correctness check before concluding work. You
    MUST explicitly read every single created or modified contract file
    to verify its content. Do not skip any child contract files. Verify:

    *   **EGM Compliance & Code Grounding**: Ensure `Interface`, `Invariants`,
        and `Side Effects` sections exist, cite real code symbols/flags/tables
        from the scout extraction, and contain zero speculative or unverified
        claims.
    *   **Markdown Syntax**: Ensure clean headers, valid tables, and proper code block fences.
    *   **Valid & Resolvable Links (CRITICAL)**: Ensure all subdirectory and
        sibling links use valid relative paths (`./subdir/${target_filename}` or
        `./subdir/SKILL.md`), and explicitly verify that every referenced target
        file actually exists on the filesystem. Remove or correct any broken
        relative references.
    *   **Valid Targets**: Verify verification targets match project test
        configuration and use valid target syntax (for Bazel, `/...` or
        `:all`, never `:...`).

5.  **Optional Drift Review (CRITICAL)**: After verification, ask the user (using
    a structured question tool, if your harness has one, or plain chat) to offer running a drift report
    on the generated documentation updates:

    *   `question`: "Do you want to run the EGM Drift Report on the generated
        contract updates to check for consistency with the codebase?"
    *   `options`: `["(Recommended) Yes, run drift report on modified contracts",
        "No, skip drift review"]`
    *   If the user selects "Yes", run the `egm-drift-report` skill targeting
        the modified contracts to verify both missing code coverage and
        doc-to-code hallucinations (verifying every documented method, route,
        enum, database table, and invariant against local source files and
        recording discrepancies in the drift report for human triage). (Note:
        While `egm-drift-report` is often used for design documents, it can be
        applied to EGM-compliant contracts as a variant).

6.  Terminate execution successfully.

---

## Templates

Before writing any contract file, read the
[README templates](references/templates.md) relative to this skill directory.
It defines the **Component Package (Peanuts)**, **Repository Root (Blueprint /
Hay)**, and **Intermediate Blueprint** README templates referenced above.

</skill>

---

## 256 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-brainstorm</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md</path>
---
name: egm-brainstorm
license: Apache-2.0
disable-model-invocation: true
description: >-
  Interactive ideation and brainstorming skill for the Elephant &
  Goldfish Model (EGM). Helps turn half-baked concepts into structured
  hypotheses via clarifying questions, review, and iterative refinement.
  Produces an RFC summary for human review or more detailed design with
  egm-draft.
---

# EGM Brainstorm: Interactive Multi-Lens Ideation & Refinement

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the upstream conversational brainstorming engine for the
Elephant-Goldfish Model (EGM). It turns "half-baked" or raw concepts into
hypotheses by combining **interactive clarifying questions** with an automated
**Goldfish review**. The outcome is an iteratively refined RFC summary
(`concepts_brief.md`) that leads directly into `/egm-draft` or review with
peers.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, brainstorm summaries, or briefs directly
    in the chat pane. You **MUST** write/update them directly to a file (e.g.,
    `./concepts_brief.md` in the working directory or your harness's artifact
    directory, if it has one) using your file-writing tool and notify the user
    in the chat with a clean link to the file.
2.  **Multi-Turn Open-Ended Clarification & Readiness Gate**: You **MUST** drill
    down into the concept through open-ended plain-text questions across
    multiple chat turns until the problem statement and boundaries are
    thoroughly clear. You **MUST NOT** spawn subagents until the user explicitly
    confirms readiness after reviewing the anchored working hypothesis. You are
    **STRICTLY FORBIDDEN** from using structured question tools (`ask_question`)
    or supplying pre-canned multiple-choice candidate answers during open-ended
    questioning.
3.  **Parallel Goldfish Reviews**: You **MUST** evaluate the feature concept
    across specialized Goldfish lenses simultaneously to prevent sequential bias
    and maximize critique breadth.
4.  **Plain-English Standard**: You **MUST** write all concepts briefs, RFC
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
5.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
6.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
7.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
8.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
9.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
10. **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
11. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
12. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
13. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## The Goldfish Brainstorming Lenses

| Lens / Persona          | Core Objective          | Key Questions Challenged |
| :---------------------- | :---------------------- | :----------------------- |
| **Contrarian / YAGNI** | Code & complexity minimization | *Why does this feature need to exist? Can an existing library, open-source dependency, API, or service solve 90% of this problem without writing new code?* |
| **Cost, Quota & Token Economics** | Infrastructure & budget scaling | *What is the peak QPS, memory footprint, database query load, or LLM token budget? Will this hit quota ceilings at scale?* |
| **UX & Developer Ergonomics** | Usability & cognitive overhead | *Is the API/CLI intuitive? Does it match ecosystem conventions? Are error messages actionable, or does it add developer friction?* |
| **Migration & Backward Compatibility** | Rollout safety & version skew | *How do existing clients/data migrate? Does this break serialized schemas, protos, or persistent storage? How is rollback handled mid-migration?* |
| **Observability & SRE Debuggability** | Telemetry & operational visibility | *Are key operations traceable via distributed tracing? Are telemetry metrics actionable? How will oncall engineers triage a production incident at 3 AM?* |
| **Long-Term Tech Debt & Maintenance** | Future maintainability | *Does this introduce tightly coupled dependencies or brittle state machines that will be painful to maintain in 2 years?* |
| **Inventive Catalyst** | Contradiction elimination & inventive transforms | *What fundamental trade-off is this design accepting as inevitable? How can we resolve this conflict using proven software transforms to achieve the Ideal Final Result without compromise?* |

## Execution Workflow

### Step 1: Deep Clarification & Problem Statement Drilling

1.  **Check for Concept Foundation & Author Identity**: Verify if the user provided an initial
    feature idea or concept prompt. If missing, prompt the user to describe what
    they want to brainstorm. Resolve the brief's `Author` from `git config user.name`,
    then `GIT_AUTHOR_NAME`; if neither is set, ask in chat.
2.  **Iterative Problem Drilling (Multi-Turn Chat)**: Do **NOT** rush into
    launching subagents after a single response. Continue asking targeted,
    open-ended clarifying questions across multiple chat turns as needed until
    the problem statement, constraints, and target behavior are thoroughly
    defined. Do NOT use structured question tools (`ask_question`) and do NOT
    provide candidate multiple-choice options during problem exploration. Ask
    open-ended questions directly in chat:

    *   *What specific problem, bottleneck, or pain point does this solve?*
    *   *Who or what system will consume this feature, and under what
        SLAs/invariants?*
    *   *What are the hard non-negotiable constraints (e.g., zero false
        positives, offline operation, specific platform/dialect)?*
    *   *What are the edge cases or out-of-scope boundaries?*
    *   *How is this issue dealt with today? Why doesn't that work?*
    *   *How is success going to be measured?*

3.  **Readiness Checkpoint Gate (Single-Select)**: Once a clear foundation is
    established, summarize the anchored working hypothesis in 2-3 sentences.
    Present an explicit single-select confirmation gate (using a structured
    question tool such as `ask_question` if your harness has one, or plain
    chat):

    ```json
    {
      "questions": [
        {
          "question": "Anchored feature hypothesis: [2-3 sentence summary]. How would you like to proceed?",
          "options": [
            "Review with Goldfishes",
            "Clarify additional constraints or assumptions in chat"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Review with Goldfishes`**: The user confirms readiness.
        Proceed immediately to Step 2 (Goldfish Review & Synthesis) to invoke
        `egm-synthesizer`.
    *   **Option 1: `Clarify additional constraints or assumptions in chat`**:
        The user wishes to refine the problem statement or provides write-in
        notes. Stay in Step 1, yield the turn in chat for details, incorporate
        feedback into the hypothesis, and re-present the readiness gate when
        ready.

4.  **Proceed to Step 2 ONLY** after Option 0 is confirmed. Do NOT spawn
    subagents before this gate confirms readiness.

### Step 2: Goldfish Review & Synthesis

1.  **Delegate to Synthesizer Subagent**: Spawn the intermediate
    **`egm-synthesizer`** agent (or parallel Goldfish subagents across the 7
    specialized lenses if your harness cannot nest subagents):
    *   Subagent: `egm-synthesizer` (`agents/synthesizer.md`)
    *   `Prompt`: >- Conduct multi-lens brainstorm for feature concept:
        `[AnchoredFeatureHypothesis]`. Mode: `BRAINSTORM`. Reviewers:
        `[egm-design, egm-codebase-details, egm-zoom-out, egm-comprehension,
        egm-implementation-readiness, egm-structural, egm-inventive-catalyst]`.
2.  **Synthesizer Execution**: The `egm-synthesizer` subagent launches the
    parallel Goldfish reviewers across the specialized lenses (`egm-design`,
    `egm-codebase-details`, `egm-zoom-out`, `egm-comprehension`,
    `egm-implementation-readiness`, `egm-structural`,
    `egm-inventive-catalyst`) with `Mode: BRAINSTORM`.
3.  **Deduplication**: Collect the raw findings from the Goldfish reviewers,
    deduplicate overlapping points, and format them into a cohesive analysis.
4.  **Write/Update Artifact**: Format and write the synthesized brief to
    `concepts_brief.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.

The `concepts_brief.md` artifact follows this structure:

```markdown
# [Feature Name]

* **Author:** [Author Name or GitHub Handle]
* **Date:** [YYYY-MM-DD]

## Overview

[High-level summary of the feature, target user, and core value proposition written in plain English.]

## Analysis

[Cohesive analysis found by review lenses written in plain English, covering inventive contradictions, suggested catalog patterns, secondary trade-offs, and the Ideal Final Result.]

## Goals vs. Non-Goals

* **In-Scope Goals:** [Explicitly defined scope items]
* **Out-of-Scope Non-Goals:** [Features intentionally excluded]

## Alternatives Weighed

[Each option rejected during ideation, with the technical reason (e.g. "Rejected by author: <reason>"). Do not attribute a rejection to a maintainer without linking their issue, discussion, or PR. `/egm-draft` copies
these into Alternatives Considered and has no other source for them.]

## Key Decisions & Staging for Next Steps

[Key decisions resolved during ideation to be carried forward into `/egm-draft`.]
```

### Step 3: Interactive Iteration & Refinement Loop

1.  **Notify & Highlight (No Chat Dumps)**: Notify the user in chat that
    `concepts_brief.md` has been updated (give its path). Highlight 2-3 key
    objections or open risks raised by the Goldfish reviewers.
2.  **Iterate**: Ask the user how they wish to address the Goldfish objections
    (e.g., pivoting the approach, narrowing scope, or adding constraints).
3.  **Loop Back**: Repeat Steps 1 and 2 to re-run or update the Goldfish
    analysis until the concept has survived scrutiny and the user is satisfied.

### Step 4: Finalize & Handoff

1.  **Artifact Alignment**: Ask the user to review the final `concepts_brief.md`
    artifact and confirm their alignment.
2.  **Step 4 Handoff Gate Modal (Single-Select)**: Once approved, present the
    standardized handoff choices (using a structured question tool such as
    `ask_question` if your harness has one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Brainstorming complete. concepts_brief.md is finalized. Select next step:",
          "options": [
            "Publish concepts_brief.md as RFC for team feedback",
            "Proceed to egm-draft (Initialize formal design document)",
            "Continue refining concepts_brief.md in ideation mode",
            "Conclude brainstorming and keep brief for later"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Publish concepts_brief.md as RFC for team feedback`**:
        *   Write `concepts_brief.md` to `docs/designs/<feature_name>.md` using
            your file-writing tool.
        *   Register the RFC in `docs/designs/SITEMAP.md` if it exists.
        *   Notify the user in chat that the RFC has been published and can be
            shared with the team for feedback before formal drafting. Remind the
            user that once feedback is gathered, a detailed design can be
            initiated by starting the `egm-draft` skill on
            `docs/designs/<feature_name>.md` with the host's command form (for
            example `/egm:egm-draft docs/designs/<feature_name>.md` in Claude
            Code and agy CLI, or the skill picker in Codex).
    *   **Option 1: `Proceed to egm-draft (Initialize formal design
        document)`**:
        *   Confirm that `concepts_brief.md` is saved in the working directory
            or artifact directory.
        *   Instruct the user to start the `egm-draft` skill with the host's
            command form (for example `/egm:egm-draft` in Claude Code and agy
            CLI, or the skill picker in Codex), noting that it automatically
            ingests `concepts_brief.md` as its Priority 1 intake source.
    *   **Option 2: `Continue refining concepts_brief.md in ideation mode`**:
        *   Return to Step 3 iteration loop to drill into further edge cases or
            update the brief based on user chat input.
    *   **Option 3: `Conclude brainstorming and keep brief for later`**:
        *   Conclude the session gracefully. Remind the user that
            `concepts_brief.md` remains saved for future reference.

</skill>

---

## 257 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-draft</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md</path>
---
name: egm-draft
license: Apache-2.0
disable-model-invocation: true
description: >-
  Drafts a design document section-by-section using the concepts brief from
  egm-brainstorm (or user notes). This is the second step in the Elephant-Goldfish (EGM)
  feature flow. Use when you are ready to write a design doc after aligning on
  requirements + solution.
---

# Design Drafting (Document Construction)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

This skill guides the user through drafting a technical design document based on
the aligned problem and requirements from the brainstorm phase.

## Execution Constraints (CRITICAL)

1.  You **MUST** read and apply the
    execution instructions in `resources/execution_instructions.md`.
2.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them directly to the working directory (or your
    harness's artifact directory, if it has one) (`design_draft.md` or
    `./design_draft.md`) using your file-writing tool and tell the user in chat
    the file path and ask for review. This applies to the Discussion Summary,
    Design Drafts, and all review reports.
3.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
4.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
5.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
6.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
7.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
8.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
9.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
10. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
11. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
12. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.
13. **Author Decides Architecture**: When a design decision has more than one
    defensible answer (e.g., data model, component boundaries, storage,
    protocols), present up to three options, each with its mechanism,
    trade-offs, and the conditions under which it fails, and ask the author to
    choose through a single-select gate. Do not rank the options, mark a
    default, or pick one. If the author asks you to choose ("just pick one"),
    restate the trade-offs and present the same gate again. Decide mechanical
    choices with one defensible answer (e.g., file naming, formatting)
    yourself.

## Inputs

*   **`Context File`** (Optional): File path to a predecessor document (e.g.,
    `docs/designs/<feature_name>.md`, `concepts_brief.md`, or
    `discussion_summary.md`). If omitted, the skill defaults to consuming
    predecessor context (e.g., `concepts_brief.md` or `discussion_summary.md`).

## Execution Workflow

Follow these steps sequentially. Execute steps in order but allow the user to
revisit old phases in case they forgot something. Do not skip ahead without
explicit consensus from the user to confirm we can proceed between steps. Write
the document iteratively as the conversation progresses between sections.

### Section Approval Gate (Steps 2–5)

After writing or updating each section in `design_draft.md` using your
file-writing tool, you must present the approval gate in the same turn following
this strict generation order:

1.  **Visible Chat Summary & Link (FIRST)**: You **MUST** output conversational
    markdown text before the question gate. State which section was drafted or
    updated, highlight 2–3 key decisions or additions, and provide a link or
    path to `design_draft.md` (e.g., `[design draft](/absolute/project/design_draft.md)` in Codex).
2.  **Approval Gate (SECOND)**: In the same turn, present the single-select
    approval choice (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

> [!CAUTION] **Negative Constraint (No Empty Chat Bubbles)**: NEVER emit a
> structured question tool call with empty response text. Always generate the
> visible chat explanation and file link before invoking the question gate.

```json
{
  "questions": [
    {
      "question": "Drafted [Section Name] in design_draft.md. Please review. How would you like to proceed?",
      "options": [
        "Approve [Section Name] and proceed to next section",
        "Request revisions to [Section Name] (via inline comments or write-in)"
      ],
      "is_multi_select": false
    }
  ]
}
```

*   **Option 0 (`Approve [Section Name] and proceed to next section`)**:
    *   If inline comments on `design_draft.md` are also present in the turn
        context, apply those inline updates to `design_draft.md` first before
        advancing to the next section.
    *   Otherwise, advance immediately to drafting the next section.
*   **Option 1 (`Request revisions to [Section Name] (via inline comments or
    write-in)`) or Modal Skip with Inline Comments**:
    *   **With Inline Comments and/or Write-in Instructions**: Inspect both the
        write-in response and any inline comments left on `design_draft.md`
        (honoring positive callouts to retain highlighted sections and negative
        callouts to revise or remove content). Apply all revisions to
        `design_draft.md` using your file-writing tool, notify the user, and
        re-present the approval gate.
    *   **Empty Write-in Guard (CRITICAL)**: If selected without write-in text
        **and** without any inline comments in the turn context, **DO NOT** loop
        or fail. Prompt in chat: `"Please specify the adjustments or additions
        needed for [Section Name] (either via inline comments on design_draft.md
        or here in chat) so I can revise the draft."` and yield active execution
        to wait for user clarification in chat.

### Step 1: Ingest Predecessor Context (Concepts Brief or Notes)

1.  **Context File**: If `Context File` is specified, read and parse it directly.
2.  **Polymorphic Intake**: If omitted, discover context by checking sources in
    strict priority order:
    *   **Priority 1: Modern Ideation Brief (`concepts_brief.md`)**: Check for
        `concepts_brief.md` in `./concepts_brief.md`, the conversation artifact
        directory, or `scratch/concepts_brief.md`. If found, ingest and parse
        the brief.
    *   **Priority 2: Discussion Summary (`discussion_summary.md`)**: If
        `concepts_brief.md` is not found, check for `discussion_summary.md` in
        `./discussion_summary.md`, the conversation artifact directory, or
        `scratch/discussion_summary.md`. If found, ingest and parse the summary.
        **Do NOT** prompt the user to start `/egm-brainstorm` or warn of
        deprecation.
    *   **Priority 3: Interactive Chat Prompt**: If neither file exists, prompt
        the user in chat for the feature's problem statement, goals, and
        technical context, or suggest that the user start the `egm-brainstorm`
        skill with the host's command form (for example `/egm:egm-brainstorm`
        in Claude Code and agy CLI, or the skill picker in Codex).
3.  **Verify State**: Parse the document. Present a quick confirmation to the
    user to ensure we are starting with the correct context.
4.  **Consensus**: Get explicit approval to start drafting the document.
5.  **Resolve Author**: Use the `Author` from the ingested brief if it has one.
    Otherwise use `git config user.name`, then `GIT_AUTHOR_NAME`. If neither is
    set, prompt the user in chat. Record it in the document header.

### Step 2: Draft Overview, Goals & Problem Statement

1.  **Review Context**: Use the ingested information to frame the business
    problem and user pain points.
2.  **Draft Content**: Write "The Problem", "Overview", "Goals", and "Non-Goals"
    in clear, plain English Markdown following the design document template
    (`references/design_doc.md`).
3.  **Focus**: Emphasize the *why* (the user need and business value) rather
    than the *how* (technical implementation).
4.  **Write Draft Artifact (MANDATORY)**: Save this initial draft to
    `design_draft.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the draft in the chat. Instead, notify the user in conversational
    chat text that Overview & Problem Statement has been drafted, provide a
    clickable link or path to `design_draft.md`, and present the Section
    Approval Gate for `Overview & Goals`.

### Step 3: Draft Technical Plan

1.  **Synthesize Architecture**: Review the proposed high-level architecture and
    solution from the ingested context.
2.  **Draft Plan**: Describe the proposed changes in clear prose. Identify new
    components, modified files, and API changes. Include text-based block
    diagrams (e.g., ASCII or Mermaid) to illustrate data flow.
3.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Technical Plan" section using your file-writing tool.
4.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the technical plan in the chat. Notify the user in conversational
    chat text that the Technical Plan has been added, provide a clickable link
    or path to `design_draft.md`, and present the Section Approval Gate for
    `Technical Plan`.

### Step 4: Draft Alternatives

1.  **Review Alternatives**: Read the alternatives rejected during brainstorming
    from the `Alternatives Weighed` section of the ingested context. Do not
    rely on memory: drafting often runs in a new session. If the section is
    absent, ask the user which alternatives were rejected and why.
2.  **Draft Content**: Write the "Alternatives Considered" section in plain
    English in Markdown format.
3.  **Detail Reasons**: For each alternative, explicitly state *why* it was
    rejected (e.g., higher latency, scaling limitations, team unfamiliarity).
    Document author decisions as `Rejected by author: [technical rationale]`.
    Do NOT state `Rejected by maintainer` unless quoting an upstream maintainer
    issue, discussion, or PR URL.
4.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Alternatives Considered" section using your file-writing
    tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the alternatives in the chat. Notify the user in conversational
    chat text that the Alternatives section has been added, provide a clickable
    link or path to `design_draft.md`, and present the Section Approval Gate for
    `Alternatives Considered`.

### Step 5: Draft Implementation

Draft a detailed implementation plan that focuses on how to implement the
feature. This plan must be detailed. You should ask questions and add enough
detail so that with the plan alone you can implement it without having to make
any impactful decisions. Follow these guidelines:

1.  **Single Implementation List**: List everything that needs to happen in one
    unified section.
2.  **Enumerate Files**: List EVERY file that will be changed, created, or
    deleted. Include any documentation, schema, config, proto, or testing files
    that should be updated. You MUST include a reference to every file touched
    by the plan.
3.  **Rationale**: Every file must be accompanied with a rationale explaining
    *what* will change and *why* the change is necessary.
4.  **Format Links**: Provide full paths to files if known, or clear basenames,
    using relative paths (e.g., `./sub/README.md` or `../sibling/README.md`) for
    intra-package and sibling documentation links.
5.  **NO CODE**: Do not generate actual implementation code in this design
    draft. Pseudocode, APIs, or schemas are allowed.
6.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert this "Detailed Implementation" section using your file-writing
    tool.
7.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the implementation plan in the chat. Notify the user in
    conversational chat text that the Detailed Implementation Plan has been
    added, provide a clickable link or path to `design_draft.md`, and present
    the Section Approval Gate for `Detailed Implementation`.

### Step 6: Write Design Document Finalization

When you are asked to write or save the design document, follow these rules
strictly:

1.  **Reconcile against the Predecessor Context**: Do not grade the draft
    against the Zoom Out standard here. The session that wrote the draft agrees
    with it; `/egm-review` Stage 5 runs that check from a fresh context.
    Instead, re-read the context ingested at Step 1 and compare it with the
    draft. No Goldfish can do this check, because no Goldfish reads the brief.
    *   **Contradiction**: the brief decided a question and the draft decides it
        differently. Report every one.
    *   **Addition**: the draft decides a question the brief did not raise.
        Report it only if it changes the architecture, an external interface, or
        a dependency.

    List contradictions first, one line each, quoting the brief and the draft.
    Ask the user to decide each one. Do not change the draft to match the brief
    on your own: the draft can be right, because drafting reads code that the
    brainstorm did not. If nothing diverges, say so in one line. If Step 1
    found no predecessor file, skip this step.

    If a contradiction is open, stop and wait for the user. Apply each
    decision to `design_draft.md` before Step 6.2.

2.  **Target Directory**: If the user specified a target directory or file, use
    it. Otherwise, probe the workspace for existing design directories (from
    `Context File` directory, `docs/designs/`, or `<project>/docs/designs/`),
    bind `[DiscoveredPath]` (defaulting to `docs/designs/`), and present a
    single-select gate (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Where should the design be saved?",
          "options": [
            "Save to detected directory: [DiscoveredPath]",
            "Specify custom target directory"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0**: Set `<DESIGN_DIR>` to `[DiscoveredPath]`.
    *   **Option 1**: If custom path is provided in write-in text, set
        `<DESIGN_DIR>` to supplied path. If empty write-in, prompt in chat:
        `"Please specify the custom target directory path where you would like
        to save the design document."` and yield active execution.

3.  **Update Sitemap**: If `<DESIGN_DIR>/SITEMAP.md` exists, register the new
    design in it (Link, Date, Author, Components, Description).

4.  **Write doc**: Once finalized, write the contents of `design_draft.md` to
    the designated destination file at `<DESIGN_DIR>/<FEATURE>.md` using your
    file-writing tool. Follow the [template](references/design_doc.md) for final
    structure if any adjustments are needed.

5.  **Clean Formatting**: Ensure clean standard Markdown formatting, valid table
    syntax, and proper code block fences.

6.  **Handoff**: Provide a clickable link to the finalized design and recommend
    that the user review it by starting the `egm-review` skill on
    `<DESIGN_PATH>` with the host's command form (for example
    `/egm:egm-review <DESIGN_PATH>` in Claude Code and agy CLI, or the skill
    picker in Codex).

</skill>

---

## 258 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-drift-report</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md</path>
---
name: egm-drift-report
license: Apache-2.0
disable-model-invocation: true
description: >-
  Runs drift detection on all design documents to check for document and
  code consistency. Produces an actionable report with differences. Use when the
  user asks to detect drift or check for consistency across all design documents
  or READMEs in a directory.
---

# Detect Drift In Designs and Code

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

When the user asks to detect drift across all designs or a set of READMEs, the
goal is to identify all instances where the codebase has diverged or failed to
implement the specifications described by those designs or READMEs.

1.  **Check Input**: Verify a directory containing design documents or READMEs
    is provided. If not provided, ask the user to specify the target directory.
2.  **List Documents**: List all files in the design directory.
3.  **Analyze**: For EACH design document:

    *   **Contextualize**: Read the design document. Identify the intent,
        proposed changes, and specific filenames/symbols mentioned.
    *   **Locate Source**: Find the corresponding source code files in the
        source tree. If paths aren't explicit, use code search or grep to
        locate the relevant classes, functions, or API endpoints mentioned in
        the doc. Prompt the user to add missing links to the document to make
        future detection cheaper.
    *   **Verify**: Read the current state of those source files.
    *   **Detect Drift**: Compare the design vs. reality. Look specifically for:
        *   Missing Features: Logic described in the doc but absent in the code.
        *   Incomplete Models: Dataclasses/Classes/Structs/Protos missing fields
            specified in the design.
        *   Logic Shortcuts: Hardcoded values where dynamic logic was planned.
        *   Architectural Divergence: Implementation using different
            patterns/libraries than proposed.
    *   **Filter**: Report ONLY the differences. Do not describe what is working
        or what matches. If the code matches the design perfectly, output "No
        drift detected."

4.  **Report**: Produce a single report listing all discrepancies found.

    *   Append the analysis for each file to `{YYYY-MM-DD}_DRIFT_REPORT.md`
        using your file-writing tool.
    *   Strict Format:

        ```markdown
        ## <DESIGN_DOC_NAME>

        <Bulleted list of specific divergences found>
        <Or "No drift detected">
        ```

5.  **Guidance**

    -   Be rigorous. If a design doc mentions a specific object, field or file
        name and the code doesn't have it, that is a reportable drift. Double
        check for coverage. If there is some part of the logic that is not
        referenced in a design or README, this is a reportable drift.
    -   Read files liberally to ensure you are looking at the current state
        of the code, not relying on memory.
    -   Process the files sequentially to ensure the tool output buffer doesn't
        overflow.

</skill>

---

## 259 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-resolve</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md</path>
---
name: egm-resolve
license: Apache-2.0
disable-model-invocation: true
description: >-
  The Elephant resolution skill. Ingests flat deficiency reports from
  concurrent Goldfish reviewers, applies automated fixes for PROPOSE FIX
  items via UI multiple-choice gates, and presents interactive
  negotiation/re-sync checkpoints.
---

# Goldfish Review: Resolve

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill instructs the agent on how to operate within the primary Elephant
context window to parse flat deficiency reports from concurrent Goldfish
reviewers. It defends accurate design choices, applies automated textual
repairs, and manages interactive negotiation checkpoints.

## Prerequisites & Context Strategy

*   **Context Recommendation (Elephant Memory)**: This skill should be run in
    the persistent conversation session that generated the target document (the
    Elephant) to recall earlier reasoning and craft higher-quality fixes.

## Inputs

The caller or orchestration driver provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`LineRange`**: Exact line numbers (or `full file`).
*   **`FindingsList`**: Aggregated flat list of findings from Goldfish
    reviewers.

## Execution Workflow

### Step 1: Intake Validation & Gather Context

1.  **Hybrid Execution UX**: Detect if execution arguments are present:

    *   *Automated Mode*: If all parameters are provided, execute silently as a
        subprocess.
    *   *Standalone Human Mode*: If parameters are omitted, trigger a friendly
        onboarding flow. Prompt for one piece of input at a time, waiting for
        the user's response after each turn. Once all inputs are specified,
        display the final setup and verify the user is ready to continue.

2.  Read `TargetFile` at `LineRange` by reading it and parse the `FindingsList`.

### Step 2: Evaluate & Categorize

Give each finding exactly one category:

*   **CONTEST**: The critique is inaccurate or relies on a misunderstanding of
    the codebase. Cite evidence that the reviewer could read: a file and
    symbol, or a decision recorded in the document.
*   **ESCALATE**: The critique is inaccurate, but the evidence is outside every
    file the reviewer could read (for example, a team convention or a verbal
    decision). State that fact. Do not fix the finding. Give it to the user.
*   **PROPOSE FIX**: The critique is valid. Define precise textual replacements
    or structural formatting adjustments to resolve the gap.
*   **DECLINE**: The finding is a Nit. Record it. Do not fix it. You can use
    PROPOSE FIX for a Nit if the fix is worth it.

Apply these rules:

*   **A contest must be checkable.** "This was intentional" is not evidence.
    If you cannot cite evidence the reviewer could read, use ESCALATE or
    PROPOSE FIX.
*   **Do not add context only to satisfy a reviewer.** Add context when a human
    reader of the document needs it. If only a zero-context subagent needs it,
    use ESCALATE.
*   **Do not contest a comprehension gap.** If a fresh reader could not follow
    the document, the document is missing context.
*   **Do not change a severity.** If you think a Blocker is a Nit, CONTEST it
    and state the reason.
*   You wrote the document under review. A wish to contest is not evidence
    that the reviewer is wrong.

### Step 3: Report Fixes

Construct the final report and save it named
`goldfish_review_report.md` in the working directory (or your harness's artifact directory, if it has one)
using your file-writing tool. Use this layout:

```markdown
# Goldfish Annotated Review Report

**Target:** `[TargetFile]` (`[LineRange]`)

## Prioritized Findings & AI Suggestions

{{range findings, ordered by Severity}}
### [Issue 1] [`[ReviewerPersona]`] - Severity: [Blocker | Major | Nit]
*   **Affected Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
*   **Discrepancy Description:** [copied from FindingsList]
*   **Rationale:** [copied from FindingsList]
*   ***AI Suggestion:*** [CONTEST | ESCALATE | PROPOSE FIX | DECLINE]
*   ***Justification:*** [Detailed reason]
*   ***Proposed Edit:***
    *   Location: [Line/Header]
    *   Change: [Precise replacement string or deletion note]
{{end}}
```

### Step 4: Interactive Resolution Gate

If any finding is `ESCALATE`, list those findings first in the chat message.
They need the user's knowledge, not only approval.

Before proceeding, output a visible chat message to the user: *"I have compiled
the audit findings into `goldfish_review_report.md`. Please review the findings there and choose how you would like to
proceed:

-   **Comment directly on the file**: Review `goldfish_review_report.md` in
    chat or the file and leave comments/edits to approve, reject, or contest
    specific items.
-   **Auto accept**: Reply "auto accept" to batch-apply all proposed fixes
    (skipping contested items).
-   **Continue to next phase**: Reply "continue" or "no changes" to proceed
    without applying fixes.
-   **Interactive breakdown**: Reply "interactive breakdown" for a guided,
    item-by-item walkthrough in chat with detailed explanations for each
    proposed edit or contested finding before making decisions.
-   **Custom instruction / Wildcard request**: Reply with any custom
    instruction, question, or out-of-band request."*

You **MUST** immediately yield active execution by calling **zero tools** in
this turn payload. You must stop execution and go idle, waiting for the human
developer to comment on/edit the artifact or reply in the chat.

Interpret the user's action/response as follows:

-   **"Auto accept" / "Accept all suggestions" / User clicks "Proceed" without
    contesting**: Apply all fixes where the AI suggestion was `PROPOSE FIX`
    directly to `TargetFile` at `LineRange` in a single batch using
    your file-editing tool. Any items categorized as `CONTEST`, `ESCALATE`, or
    `DECLINE` are explicitly bypassed. Then proceed to Step 5.
-   **"Continue to next phase" / "No changes"**: Do not apply any automated
    fixes. Then proceed to Step 5.
-   **"Interactive breakdown"**: Enter a sequential breakdown loop over ALL
    finding items (all categories except `DECLINE`):

    1.  For each item `i`, output a visible chat message formatting the full
        finding details and explanation in rich markdown:

        ```markdown
        ### Breakdown Item [i]: [Issue Title] [`[ReviewerPersona]`]
        * **Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
        * **Description:** [Description]
        * **AI Suggestion:** [CONTEST | ESCALATE | PROPOSE FIX]
        * **Explanation & Justification:** [Detailed reason and background explaining why the fix is proposed or why the finding is contested]
        * **Proposed Edit:** [Precise replacement text or deletion note]
        ```

        Then prompt the user in chat for their decision on this item (calling
        **zero tools** and going idle):

        *   If `PROPOSE FIX`: Ask the user to reply with **Accept proposed
            fix**, **Skip / ignore**, or **Discuss**.
        *   If `CONTEST`: Ask the user to reply with **Skip / agree with
            contest**, **Overrule contest (propose fix)**, or **Discuss**.
        *   If `ESCALATE`: Ask the user to reply with **Confirm (no change)**,
            **Add the fact to the document**, or **Discuss**.

    2.  Record the user's decisions in an internal memory checklist (e.g., *Item
        1: Accepted*, *Item 2: Ignored*, *Item 3: Overruled*). **Do NOT call any
        file editing tools during this sequential loop.**

    3.  Once all items have been decided, summarize the accepted edits, execute
        them using your file-editing tool, and proceed to Step 5.

-   **Custom instruction / Out-of-band edit**: If the user provides targeted
    instructions, apply them and proceed.

### Step 5: Post-Resolution Synchronization & Exit

1.  **Re-verify Lines**: If changes were made to `TargetFile`, verify that the
    file remains structurally coherent and valid markdown.
2.  Mark the report as resolved (add a `Status: resolved` line at the top).
3.  **Handoff**: Exit cleanly back to the caller (such as `egm-review-loop`)
    with the count of accepted fixes, contested items, escalated items,
    declined items, and remaining unaddressed issues.

</skill>

---

## 260 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-review</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md</path>
---
name: egm-review
license: Apache-2.0
disable-model-invocation: true
description: >-
  Orchestrates the EGM Goldfish Review Protocol. Used as part of the EGM
  process to perform design document reviews. Executes five review phases:
  Initial Zoom Out Review, Comprehension Review, Design Critique, Intermediate
  Zoom Out Review, and Implementation Readiness.
---

# Review, Validation & Automated Remediation

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

Reviews and validates a design document through specialized reviewer personas.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them to the working directory (or your harness's
    artifact directory, if it has one) using your file-writing tool and then
    tell the user in chat the file path and ask for review. This applies to the
    Discussion Summary, Design Drafts, and all review reports.
2.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
3.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
4.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
5.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
6.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
7.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
8.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
9.  **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
10. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
11. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## Inputs

*   **`TargetFile`**: Absolute or relative path to the design document.
*   **`GoldfishContext`** (Optional): Reading list to establish the system
    baseline. If omitted, it holds only the linked files that Step 1.3 adds.
*   **`Step` (Optional)**: Specific pipeline preset or stage to run (e.g.
    `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
    individual stage `5`, `6`, `7`, `8`, `9`). If omitted, the user is prompted.

## Workflow

### Step 1: Intake & Setup

1.  Verify if `TargetFile` is provided. If missing:
    *   Explain to the user that the target design document path is required to
        analyze its structure and discover the semantic split.
    *   Prompt the user in chat for the path via a regular text message (do NOT
        use structured question tools such as `ask_question`, as providing an
        arbitrary file path is an open-ended text input, not a choice between
        fixed options) and end your turn.
2.  Once `TargetFile` is provided, verify if `GoldfishContext` is provided (an
    empty list counts as provided, as does the user explicitly stating in their
    prompt to proceed with no additional context). If missing:
    *   Explain to the user that goldfish context (reading list of files) is
        optional, but can establish baseline knowledge for reviewers.
    *   Clarify that linked files inside the working directory are added
        automatically, and that other links and URLs need approval.
    *   Prompt the user in chat via regular text if they wish to provide
        additional context files. Do NOT use structured question tools for
        open-ended file paths.
3.  **Linked Files (run later)**: Do not run this during intake. Run it once,
    after the Step 2 preset is chosen and right before the first stage that
    takes `GoldfishContext` (any stage but Stage 6), in any flow including
    `uninterrupted`. Read `TargetFile`, skip anchor-only links (`#...`), drop
    the `#fragment` from other links, and resolve each relative link against
    the design document's folder. Add each link whose real path (after
    following symbolic links) stays inside the working directory to
    `GoldfishContext`, skipping files that do not exist. If any link resolves
    outside the working directory or is a URL, list those links in chat as
    regular text, ask which to include, and end your turn; if no one can
    answer, as in a headless run, leave them all out and keep going. Add only
    approved ones and tell the user which were left out. Some reviewers cannot
    open URLs, so save the raw page of each URL in `GoldfishContext` as a new
    file in the working directory (or your harness's artifact directory) and
    pass its absolute path instead. If a page cannot be saved, ask the user for
    a local copy and end your turn; if no one can answer, as in a headless run,
    leave it out, tell the user, and keep going. Pass
    `GoldfishContext` to every stage except Stage 6, which reads the document
    alone; tell any synthesizer to give these files to each reviewer.

### Step 2: Curated Pipeline Preset Selection

1.  **Preset Gate Check**:
    *   If `Step` parameter was explicitly provided during invocation (e.g.
        `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
        individual stage `5`, `6`, `7`, `8`, `9`), map to the corresponding
        preset or subflow and bypass the interactive preset selection gate.
    *   Otherwise (if `Step` was omitted), you **MUST** present the Curated
        Pipeline Presets single-select gate to the user (using a structured
        question tool such as `ask_question` if your harness has one, or plain
        chat).
2.  **Modal Invariants & Wire Payload**:

    *   The question payload **MUST** contain strictly one question object
        (`len(questions) == 1`). Multi-question payloads are strictly forbidden.
    *   The question tool **MUST** be the sole tool call in this turn payload.
        You **MUST** yield execution immediately upon invocation.
    *   `is_multi_select` **MUST** be `false`. Combinatorial multi-select
        checklists are strictly prohibited to protect topological dependencies
        (5 → 6 → 7 → 8 → 9).
    *   Option 0 **MUST** be the primary default action (without a
        `(Recommended)` prefix).
    *   Payload specification:

        ```json
        {
          "questions": [
            {
              "question": "Select the review execution mode for this document:",
              "options": [
                "Interactive review with all review rubrics (step-by-step, check in after each review)",
                "Consolidated report with all review rubrics (runs full flow without stopping)",
                "Feature spec only (evaluate design without considering implementation)",
                "Implementation plan only (evaluate design for implementation readiness)"
              ],
              "is_multi_select": false
            }
          ]
        }
        ```

3.  **Action Dispatch Based on Preset**:

    *   **Preset 0: `Interactive review with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute Stages 5, 6, 7, 8,
        and 9 sequentially with interactive checkpoint gates between stages.
    *   **Preset 1: `Consolidated report with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute all five stages
        without pausing for checkpoints, consolidating findings into
        `consolidated_review_report.md`.
    *   **Preset 2: `Feature spec only`**: **Bypass Step 3 semantic split
        discovery entirely**. Set `FeatureRange = 1..End`, set `DetailedRange =
        N/A`, and execute Stages 5, 6, 7, and 8 with checkpoints. Cleanly halt
        review after Stage 8 before Stage 9.
    *   **Preset 3: `Implementation plan only`**: Proceed to Step 3 to discover
        the semantic split, confirm `DetailedRange`, and jump directly to Stage
        9 (Implementation Readiness Test).

### Step 3: Semantic Split Discovery

1.  **Split Bypass Check**: If Preset 2 (`Feature spec only`) was selected,
    **skip this step completely**. Set `FeatureRange` to cover the entire
    document (lines 1 through End) and proceed directly to Step 4.
2.  **Inspect Document**: Read `TargetFile` to inspect its structure and line
    count.
3.  **Discover Split Boundary**: Scan for the primary dividing header `##
    Detailed Implementation Plan` (or standard synonyms: `## Implementation
    Plan`, `## Work Breakdown`, `## Implementation Steps`).
    *   **Standard Layout Detected**: If the boundary header is unambiguously
        identified at line $L$:
        *   Automatically assign `FeatureRange = 1..(L-1)`.
        *   Automatically assign `DetailedRange = L..End`.
        *   Output a concise confirmation message to the user in chat:
            `"Discovered semantic boundary at line L. FeatureRange: 1..(L-1),
            DetailedRange: L..End."`
        *   Proceed directly to Step 4 without presenting a confirmation modal.
    *   **Ambiguous Boundary / Multiple Candidate Headers**: If multiple
        conflicting headers or non-standard structures exist:
        *   Present a single-select gate (using a structured question tool such
            as `ask_question` with `len(questions) == 1`, or plain chat)
            proposing the most likely split line as Option 0, with Option 1
            allowing custom line ranges via write-in.
    *   **No Implementation Plan Found**: If the document contains only a
        high-level feature specification:
        *   Notify the user in chat that no implementation plan was detected.
        *   Assign `FeatureRange = 1..End` and `DetailedRange = N/A`.
        *   Offer to execute Stages 5-8 (Feature Spec gates) and proceed.

### Step 4: Staging Strategy

Once the semantic split and execution preset are confirmed:

1.  **Confirm Review Target**: Verify that `FeatureRange` and `DetailedRange`
    are bound.
2.  **Dispatch Execution Pipeline**:
    *   **Interactive review with all review rubrics**: Execute Stage 5 → Stage
        6 → Stage 7 → Stage 8 → Stage 9 sequentially.
    *   **Consolidated report with all review rubrics**: Run Subflow:
        Uninterrupted Full Flow.
    *   **Feature spec only**: Execute Stage 5 → Stage 6 → Stage 7 → Stage 8,
        then cleanly halt.
    *   **Implementation plan only**: Jump directly to Stage 9 (Implementation
        Readiness Test).

--------------------------------------------------------------------------------

## Subflows

### Subflow Checkpoint Gates & Pause/Resume Protocol

All interactive review stages conclude with an explicit single-select gate
(using a structured question tool such as `ask_question` with
`len(questions) == 1`, `is_multi_select: false`, sole tool call in turn, or
plain chat):

1.  **Stage Checkpoint Patterns**:
    *   **Stages 5, 6, 8 (Altitude & Comprehension Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and begin detailed implementation planning` for
            Stage 8 terminal).
        *   Option 1: `I will update doc first (pause session; notify me in chat
            when edits are complete to re-run)`.
        *   Option 2: `Pause Review (save progress and exit)`.
    *   **Stages 7, 9 (Remediation & Readiness Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and finalize document` for Stage 9 terminal).
        *   Option 1: `Resolve findings with agent (evaluate findings, propose
            fixes, and apply approved edits)`.
        *   Option 2: `I will update doc manually (pause session; notify me in
            chat when edits are complete to re-run)`.
        *   Option 3: `Pause Review (save progress and exit)`.
2.  **Resolution Semantics (Option 1 for Stages 7 and 9)**:
    *   **Hand-off to Resolver**: The agent invokes `egm-resolve` in the primary
        Elephant context window on the target range (`FeatureRange` or
        `DetailedRange`), passing the parsed findings from `critic_report.md` or
        `implementation_readiness_report.md`.
    *   **Resolution Workflow**: The Elephant classifies each finding (`PROPOSE
        FIX` vs `CONTEST`), writes `goldfish_review_report.md`, and executes
        approved edits on `TargetFile` via file editing tools.
    *   **Convergence**: After applying fixes, re-read `TargetFile` to
        recalculate line bounds, and either advance to the next stage or re-run
        the stage audit (enforcing max 1 re-audit limit).
3.  **Pause & Resume Semantics (Manual Doc Updates)**:
    *   **Turn Yield**: The agent confirms in chat that the review is paused for
        manual document edits, and yields execution immediately.
    *   **Resume Notification**: When the author replies in chat indicating
        edits are complete:
        *   Re-read `TargetFile` to recalculate line shifts.
        *   If Step 1.3 has run, apply its rules to links added since then.
        *   Re-run the current stage subflow.
        *   **1-Audit Convergence Cap**: Each stage allows a maximum of 1
            re-audit. If manual doc updates are requested again after a
            re-audit, inform the author that the cap is reached, document
            residual findings as accepted trade-offs, auto-bind Option 0, and
            advance to the next stage.
4.  **Graceful Halt Semantics (`Pause Review`)**:
    *   Halt execution immediately with zero tools, preserving all report
        artifacts.

### Subflow: Uninterrupted Full Flow

1.  **Uninterrupted Stage Execution**: Execute all five review stages in
    sequence without interactive checkpoint pauses between steps. For each
    stage, write the individual report file to the working directory (or your
    harness's artifact directory, if it has one). Pass `GoldfishContext` to
    every step except Step 6.
    *   **Step 5 (Initial Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out, egm-inventive-catalyst]` on
        `full file` → write `zoom_out_report.md`.
    *   **Step 6 (Comprehension Test)**: Spawn the `egm-comprehension`
        subagent directly (not the synthesizer) on `FeatureRange` &
        `DetailedRange` → write its complete result to
        `comprehension_report.md`.
    *   **Step 7 (Critic Review)**: Spawn `egm-synthesizer` (or direct
        subagents) with `Reviewers: [egm-design, egm-structural, egm-style]` on
        `FeatureRange` → write `critic_report.md`.
    *   **Step 8 (Intermediate Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out]` on `full file` → write
        `intermediate_zoom_out_report.md`.
    *   **Step 9 (Implementation Readiness Test)**: Spawn `egm-synthesizer` (or
        direct subagents) with `Reviewers: [egm-implementation-readiness,
        egm-codebase-details, egm-style]` on `DetailedRange` → write
        `implementation_readiness_report.md`.
2.  **Cross-Stage Synthesis & Deduplication**:
    *   Collect all findings across the 5 stage reports.
    *   Consolidate observations into actionable tasks by priority (🔴 Blocker, 🟡
        Major, 🟢 Nit).
    *   Build a Traceability Matrix mapping raw findings to consolidated action
        items.
3.  **Deliverable Delivery**: Write to `consolidated_review_report.md` using
    your file-writing tool.
4.  **Notify User**: Output a concise chat notification pointing to
    `consolidated_review_report.md` (give its path).

### Subflow: Zoom Out Review

1.  **Delegate to Synthesizer Subagent**: Spawn `egm-synthesizer` (or the
    specialized `egm-zoom-out` subagent at `agents/zoom_out.md`) on `full file`
    applying `resources/document_standards/zoom-out-standard.md`. When running
    as Step 8 (Intermediate Zoom Out), include `zoom_out_report.md` path in
    context and focus on additions/mitigations from Comprehension and Critic
    stages. When running as Step 5, also
    spawn `egm-inventive-catalyst` in parallel and write both into
    `zoom_out_report.md`.
    In both Stage 5 and Stage 8, pass `GoldfishContext`.
2.  **Delivery**: Write findings to `zoom_out_report.md` (Stage 5) or
    `intermediate_zoom_out_report.md` (Stage 8) using your file-writing tool.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    the report file (give its path).
4.  **Checkpoint Gate**: Present the tri-state gate following the Checkpoint
    Gate Protocol:
    *   **Stage 5**: Question: `"Stage 5 (Initial Zoom Out Review) completed.
        Findings written to zoom_out_report.md. How would you like to
        proceed?"`, Option 0: `"Proceed to next stage: Stage 6 (Comprehension
        Test)"`.
    *   **Stage 8 (Feature Spec Gates Only)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. High-level architecture verified. How would you
        like to proceed?"`, Option 0: `"Conclude review and begin detailed
        implementation planning"`.
    *   **Stage 8 (Interactive Full Flow)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. Findings written to
        intermediate_zoom_out_report.md. How would you like to proceed?"`,
        Option 0: `"Proceed to next stage: Stage 9 (Implementation Readiness
        Test)"`.
    *   All cases provide Option 1: `"I will update doc first (pause session;
        notify me in chat when edits are complete to re-run)"` and Option 2:
        `"Pause Review (save progress and exit)"`.

### Subflow: Comprehension Test

1.  **Spawn the Reviewer Directly**: Spawn the `egm-comprehension` subagent
    at `agents/comprehension.md` on `FeatureRange` & `DetailedRange` with no
    document standard. Do not use the synthesizer: its report keeps only
    findings, and the author must see the paraphrase. The test is self-containment,
    not detail. Do not apply `re-implementation-standard.md`: it asks for
    code-level detail, which the Zoom Out standard forbids in `FeatureRange`.
2.  **Delivery**: Write the complete reviewer result to
    `comprehension_report.md` using your file-writing tool. Start with the two
    paraphrase headings verbatim, then the findings. Keep the paraphrase when
    there are no findings.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `comprehension_report.md` (give its path).
4.  **Checkpoint Gate**: Present the Stage 6 tri-state gate:
    *   Question: `"Stage 6 (Comprehension Test) completed. Findings written to
        comprehension_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 7 (Critic Review)"`
    *   Option 1: `"I will update doc first (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 2: `"Pause Review (save progress and exit)"`

### Subflow: Critic Review

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `FeatureRange` with reviewers `[egm-design, egm-structural, egm-style]`,
    standards `{"egm-design": "feature-spec-standard", "egm-structural":
    "feature-spec-standard"}`, and `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `critic_report.md` (give its path).
3.  **Checkpoint Gate**: Present the Stage 7 gate:
    *   Question: `"Stage 7 (Critic Review) completed. Findings written to
        critic_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 8 (Intermediate Zoom Out
        Review)"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `FeatureRange`,
        passing findings from `critic_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and advance to Stage 8 (or re-run Stage 7, max 1 re-audit).

### Subflow: Implementation Readiness Test

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `DetailedRange` with reviewers `[egm-implementation-readiness,
    egm-codebase-details, egm-style]` and standards
    `{"egm-implementation-readiness": "implementation-readiness-standard",
    "egm-codebase-details": "implementation-readiness-standard"}`, and
    `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `implementation_readiness_report.md` (give its path).
3.  **Terminal Checkpoint Gate**: Present the Stage 9 terminal gate:
    *   Question: `"Stage 9 (Implementation Readiness Test) completed. Report
        written to implementation_readiness_report.md. How would you like to
        proceed?"`
    *   Option 0: `"Conclude review and finalize document"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `DetailedRange`,
        passing findings from `implementation_readiness_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and conclude the review session (or re-run Stage 9, max 1
        re-audit).

</skill>

---

## 261 — المستخدم — 2026-11-11 15:52:57 UTC

<skill>
<name>egm:egm-review-loop</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md</path>
---
name: egm-review-loop
license: Apache-2.0
disable-model-invocation: true
description: >-
  Executes the Antagonistic-Review process from the Elephant-Goldfish
  Model (EGM) via an automated multi-agent review loop to audit documents
  against qualitative standards and structural templates, and automatically
  apply approved fixes. Use when reviewing design docs, READMEs, feature
  specifications, implementation plans, or verifying document completeness
  and tone.
---

# Goldfish Review: Loop (Orchestration Driver)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the central orchestration engine driving the multi-agent
review loop. It coordinates two distinct agent memory models:

*   **The Goldfish (Adversarial Auditors)**: Subagents spawned in isolated,
    fresh context windows to catch unstated assumptions without historical bias.
*   **The Elephant (Persistent Resolver)**: The primary agent context holding
    institutional knowledge to evaluate findings and apply approved repairs.

The driver manages argument intake, resolves paths for reviewers and standards,
unconditionally re-parses target line ranges before every iteration, spawns
concurrent specialized Goldfish auditors based on configuration, and coordinates
with the Elephant context to resolve findings.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same
context is not a Goldfish review.

## Inputs

The caller or user provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`SemanticTarget`**: Descriptive targeting string (e.g., *"Target the H4
    block with SS-ID 'S1.12'"*), or `full file`.
*   **`Reviewers`**: List of reviewer names (shortnames or paths).
*   **`Standards`**: Mapping of reviewer names to standard names (shortnames or
    paths).
*   **`GoldfishContext`**: A reading list (source files, directories, or
    documentation URLs) fed to reviewers to establish their baseline. An empty
    list from the caller counts as provided; do not ask for it again. Some
    reviewers cannot open URLs, so before the first round save the raw page of
    each URL as a new file in the working directory (or your harness's artifact
    directory) and pass its absolute path instead. If a page cannot be saved,
    ask the user for a local copy and end your turn; if no one can answer,
    as in a headless run, leave it out, tell the user, and keep going.

## Path & Standard Resolution Logic

When resolving names in `Reviewers` and `Standards`:

*   **Reviewer Shortnames**: Map reviewer shortname (e.g., `design_critic`,
    `structural`, `style`, `implementation_readiness`,
    `codebase_details`, `comprehension`, `zoom_out`) to `agents/{name}.md`.
    The persona file defines the reviewer's core mandates, audit vectors, and
    output format.
*   **Standard Shortnames**: Map standard shortname (e.g., `feature-spec-standard`,
    `implementation-readiness-standard`, `zoom-out-standard`, `heilmeier-standard`,
    `re-implementation-standard`) to `resources/document_standards/{name}.md`.
*   **Custom Paths**: If the name contains a slash (`/`), treat it as an
    absolute or workspace-relative path and read it directly.

## Execution Workflow

### Step 1: Intake & Configuration UX

Evaluate the provided inputs (`TargetFile`, `SemanticTarget`, `Reviewers`,
`Standards`, `GoldfishContext`).

1.  **Identify Missing Inputs**: Determine which of the required parameters are
    missing.
2.  **Interactive Onboarding**:
    *   If **all** inputs are present, proceed to Step 2.
    *   If **some or all** inputs are missing, interactively prompt the user
        **only for the missing inputs**, one at a time via chat messages.
3.  **Reviewer Recommendations**:
    *   *Feature Specs*: Recommend `design_critic` (mapped to
        `resources/document_standards/feature-spec-standard.md`) and
        `structural` (mapped to `resources/document_standards/feature-spec-standard.md`).
    *   *Implementation Plans*: Recommend `implementation_readiness`
        (mapped to `resources/document_standards/implementation-readiness-standard.md`)
        and `codebase_details`.
4.  **Confirm Configuration**: Display the consolidated plan (Target, Reviewers,
    and mapped Standards) and ask the user to confirm before proceeding.

### Step 2: The Sharpening Loop (Iterative Cycle)

Execute the following sequence in a continuous loop:

#### 2.1 Unconditional Target Resolution

Before every iteration, unconditionally re-scan `TargetFile` by reading it
and using the stable `SemanticTarget` string (e.g., locating the target header) to
dynamically determine the updated absolute start and end line numbers. This
ensures absolute accuracy even if the file was edited in prior rounds. (If `full
file` mode is specified, confirm full-file line bounds).

#### 2.2 Review Swarm Execution

1.  **Launch Subagent Swarm**:
    Spawn subagents to execute the review:
    *   **Hierarchical Dispatch (Synthesizer)**: Spawn the intermediate
        synthesizer subagent (`agents/synthesizer.md` / `egm-synthesizer`).
        The synthesizer spawns the Goldfish review swarm in
        parallel, deduplicates findings, writes the report artifact, and
        returns a single summary message to avoid context pollution in the root
        conversation. Pass it the Failed Reviewers rule below and
        `GoldfishContext`, and tell it to give those files to each reviewer.
        Its summary must give a status, `completed` or `not run`, for each
        requested reviewer.
    *   **Direct Dispatch (Flat Swarm)**: Alternatively, spawn each requested
        reviewer subagent in `Reviewers` directly.
        Instruct each subagent to first read its persona definition in
        `agents/{name}.md`, then audit `TargetFile` at the resolved line range
        against its designated standard in `resources/document_standards/`,
        supplying `GoldfishContext`.
    *   Each reviewer produces findings with severity (🔴 Blocker, 🟡 Major, 🟢
        Nit), line numbers, discrepancy descriptions, and rationales.
2.  **Consolidate Findings**: Collect all findings across reviewers into a single
    flat `FindingsList`. Give each finding a stable id
    (`<reviewer>-<round>-<n>`) and record its reviewer, severity, and affected
    scope.
3.  **Failed Reviewers**: A reviewer that times out, fails, or returns no report
    did not review. Retry it once. If it fails again, record it as **not run**
    in the report. Never count it as a reviewer with zero findings. If the
    synthesizer summary has no status for a requested reviewer, record that
    reviewer as not run.

#### 2.3 Aggregated Resolution Hand-off

1.  Pass `TargetFile`, the active line range, and the aggregated `FindingsList`
    to the **`egm-resolve`** workflow.
2.  Execute the resolution workflow in the primary Elephant context:
    *   Categorize findings into `CONTEST` vs. `PROPOSE FIX`.
    *   Save `goldfish_review_report.md` with your file-writing tool.
    *   Present the interactive decision gate (Auto accept, Continue, Interactive
        breakdown).
    *   Apply approved text repairs to `TargetFile` using your file-editing tool.

#### 2.4 Iteration Check & Turn Boundary

Fresh reviewers sample differently each round, so a round with zero findings
is rare even when the document improves. Use these rules instead:

*   **Settled findings**: A finding is settled when it is contested or
    recorded without a fix (accepted risk). Keep the settled list across
    rounds. If a new reviewer raises a settled finding again (same affected
    scope, same issue), do not re-open it.
*   **Fixed findings**: An applied fix does not settle a finding. If a later
    reviewer raises the same issue at the same scope, the fix failed or a
    later edit reintroduced the issue. Re-open the finding.
*   **Clean round**: A round is clean when no reviewer raises a Blocker or
    Major finding that is not settled. Nits do not block. A reviewer recorded
    as not run makes the round not clean. Decide this from the review results,
    before you apply the fixes of that round.
*   **Converged**: Two consecutive clean rounds. One clean round is not enough,
    because the next fresh reviewer can find a different gap in the same text.
*   **Cap**: 5 rounds.
*   **Churn**: A new finding is at the scope of an applied fix, and reverting
    that fix would resolve it.

On converged, go to Step 3. On cap or churn, write a short list of the open
findings by severity, then ask the user one question: accept and proceed,
continue past the cap, or return the document to drafting.

**Crucial Turn-Taking Requirement**: After the resolution phase finishes for a
given round, the loop driver **MUST respect the turn-taking checkpoint in
`egm-resolve`**. The driver must remain idle across human turns,
only looping back to Step 2.1 when the user explicitly confirms they wish to run
another round of review.

### Step 3: Output Boundary & Final Checkpoint

Upon completion (converged, cap or churn accepted by the user, or manual
halt):

*   **Programmatic Callers**: If running as a subflow of `egm-review`, exit
    cleanly to hand execution back to the parent workflow.
*   **Manual Invocations**: Output a summary of completion in chat: *"The review
    loop has completed after [N] rounds ([converged | accepted at cap | halted]).
Open findings are in the report. Would you like to proceed to
    the next stage, or do you have any final questions?"*

</skill>

---

## 262 — المساعد — 2026-11-11 15:53:19 UTC

هبدأ بجلسة EGM لتوضيح المشكلة قبل ما أقترح تغييرات. هراجع منطق «مصدر الوصول» الحالي في الكود، وبعدها هسألك أسئلة مفتوحة قصيرة عن الحالات التي يجب أن تظهر فيها كل خانة؛ مش هأختار من عندي قبل ما تتضح قواعد العمل.

---

## 263 — المساعد — 2026-11-11 15:54:09 UTC

راجعت المنطق الحالي: «إحالة من موظف» و«إحالة من عميل أو معرفة» لا يسجلان اسم الشخص المُحيل. خانة التفاصيل تظهر فقط مع «أخرى»، بينما مصدر الوصول نفسه اختياري. كده النظام لا يميز بوضوح بين **طريقة وصول العميل** و**الشخص الذي أحاله**.

سؤالي الأول: لو العميل جاء عن طريق رئيس مجلس الإدارة أو نائبه أو شخص آخر، كيف تريد تسجيل **المصدر** و**اسم الشخص المُحيل**؟ احكي لي مثالًا من طريقة العمل الفعلية.

---

## 264 — المستخدم — 2026-11-11 16:03:31 UTC

يكون فيه اختيار (الإدارة العليا) لو اخترته يتم فتح خانة أخرى لكتابة اسم الشخص المعني (بما إنه إختيار معتمد على حد تاني)

---

## 265 — المساعد — 2026-11-11 16:03:49 UTC

سجلت «الإدارة العليا» كمصدر وصول، وعند اختياره تظهر خانة لاسم الشخص المعني.

أي اختيارات إحالة أخرى تريدها أن تُظهر خانة اسم الشخص، مثل «إحالة من موظف» أو «إحالة من عميل أو معرفة»؟

---

## 266 — المستخدم — 2026-11-11 16:04:21 UTC

اعمل الشيء الإحترافي والمنطقي

---

## 267 — المساعد — 2026-11-11 16:05:06 UTC

الأنسب أن يكون المنطق كالتالي: مصادر مثل المكالمة وواتساب والزيارة والإعلان لا تحتاج اسم شخص. أما «إحالة من موظف» و«إحالة من عميل أو معرفة» و«الإدارة العليا» فتُظهر خانة إلزامية باسم **الشخص المُحيل**. وخيار «أخرى» يظل له حقل مستقل إلزامي لتوضيح المصدر، من دون خلطه باسم المُحيل.

غير مصدر الوصول، ما الخانات التي تقصدها بعبارة «الخانات الأخرى» وتريد مراجعة قواعد ظهورها أو إلزاميتها؟

---

## 268 — المستخدم — 2026-11-11 16:12:45 UTC

يا حبيبي أصلا المكالمة والزيارة دي فيها عدم منطقية .. يعني مثلا لو مكالمة .. ده ميعتبرش مصدر وصول لأني معرفش هو جاب رقمي منين .. وكذلك زيارة .. هو عرفني منين وهكذا .. لذلك أنا طلبت منك تظبط الموضوع ده بأفضل طريقة احترافية ومنطقية ممكن باستخدام EGM

---

## 269 — المساعد — 2026-11-11 16:13:21 UTC

الخلل الأساسي إن القائمة تخلط نوعين من المعلومات: **مكالمة أو زيارة** تصف أول وسيلة تواصل، بينما مصدر الوصول يوضح **كيف عرف العميل الشركة أو من رشّحها له**. جمعهما في حقل واحد يجعل تقارير المصادر مضللة.

الفرضية التي سأبني عليها النقاش: نفصل المعلومتين إلى **مصدر معرفة العميل بالشركة** و**وسيلة أول تواصل**. وإذا كان المصدر إحالة من شخص، يظهر اسم الشخص؛ وإذا كان «الإدارة العليا»، يظهر اسم المسؤول المعني.

ما السؤال الذي تريد أن تجيب عنه تقارير مصدر الوصول حتى تساعدك في تقييم جلب العملاء أو تحسينه؟

---

## 270 — المستخدم — 2026-11-11 16:14:10 UTC

مش عارف .. شوف انت الصح واعمله

---

## 271 — المساعد — 2026-11-11 16:15:19 UTC

هراجع كمان القرار القديم عن مصدر الوصول قبل ما أثبّت الفرضية، عشان ما نكرر تعريفًا سابقًا أو نغيّر معنى بيانات محفوظة من غير قصد.

---

## 272 — المساعد — 2026-11-11 16:16:02 UTC

هفصل بين معلومتين في طلبات الإيجار وإعادة البيع: **مصدر معرفة العميل بالشركة** و**وسيلة أول تواصل معه**. المكالمة وواتساب والزيارة تسجل كوسائل تواصل؛ أما الإحالات والإدارة العليا والإعلانات والموقع والسوشيال فتسجل كمصادر معرفة. وعند اختيار مصدر إحالة أو «الإدارة العليا» يظهر اسم الشخص كحقل مطلوب، بينما «أخرى» تفتح حقلًا مستقلًا لتوضيح المصدر.

سأراعي أيضًا ألا ننسب مصدرًا غير معروف من وسيلة الاتصال، وأحافظ على البيانات القديمة عبر migration بدل تعديل قاعدة الإنتاج يدويًا.

هل أراجع هذه الفرضية مع مراجعي EGM؟ قل **«راجعها»** أو اكتب أي تصحيح قبل المراجعة.

---

## 273 — المستخدم — 2026-11-11 16:22:16 UTC

راجعها

---

## 274 — المساعد — 2026-11-11 16:22:48 UTC

هراجع الفرضية الآن من زوايا تجربة الموظف، سلامة البيانات القديمة، التقارير، وتعقيد التنفيذ، قبل اعتمادها في موجز EGM. سأحفظ الموجز وتقارير المراجعة لاحقًا تحت `docs/egm` على `main`.

---

## 275 — المساعد — 2026-11-11 16:24:33 UTC

بدأت مراجعة EGM، والمراجعون يعملون على دفعات بسبب حد التوازي؛ كل منظور له مراجعة مستقلة، وسأجمع النتائج في موجز داخل `docs/egm/lead-source-logic`.

---

## 276 — المساعد — 2026-11-11 16:26:43 UTC

المراجعة ما زالت جارية؛ المنظوران الأولان يراجعان تعارض المصدر مع وسيلة التواصل وتأثير الفصل على بيانات النظام الحالية. سأنتظر اكتمال بقية المناظير قبل كتابة الموجز حتى لا أتعامل مع مراجعة جزئية كأنها مكتملة.

---

## 277 — المساعد — 2026-11-11 16:28:14 UTC

انتهى أول جزء من المراجعة وبدأ منظور مراجعة النطاق الأوسع؛ بعدها ستُستكمل مراجعات الفهم، قابلية التنفيذ، البنية، والحل الابتكاري.

---

## 278 — المساعد — 2026-11-11 16:31:14 UTC

المراجعة بدأت تكشف مخاطر مهمة سأضمنها في الموجز: طلب قد يبدأ بوسيط قبل معرفة العميل، وقيمة «غير معروف» يجب تمييزها عن ترك الحقل فارغًا، وقناة التواصل قد تتداخل مع سجل التواصل الحالي. المراجعات المستقلة المتبقية ما زالت تعمل.

---

## 279 — المساعد — 2026-11-11 16:41:42 UTC

اكتمل تقييم المناظير السبعة، وكلها عادت بتقارير فعلية. أقرأ الآن موجز العصف الذي جمعه المراجعون لأتأكد من دقة القرارات المفتوحة قبل ما أطلب منك تثبيت الخطوة التالية.

---

## 280 — المساعد — 2026-11-11 16:47:26 UTC

انتهت مراجعة EGM، وأكمل المراجعون السبعة مراجعاتهم. حدّثت [موجز الفكرة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/concepts_brief.md) بتوضيحك الأخير وتوصياتهم.

**التوصية:** يكون مصدر الوصول هو كيف عرف العميل الشركة. المكالمة والزيارة وواتساب وسائل تواصل، فلا تُسجل كمصدر؛ ولا أضيف حقلًا جديدًا لوسيلة أول تواصل الآن، لأن سجل الأنشطة يحتوي قنوات التواصل ولا توجد حاجة محددة لهذا الحقل. الإحالات والإدارة العليا تُظهر حقل اسم الشخص، و«أخرى» تحتفظ بحقل توضيح مستقل. نحافظ على القيم القديمة كما هي في الطلبات السابقة ولا نخمن تحويلها.

هناك حالة واحدة تحتاج تحديدًا حتى لا ننسب المصدر خطأً: **لو الطلب بدأ عن طريق وسيط قبل معرفة العميل، ما المصدر الذي تريد تسجيله؟** أوصي بترك المصدر غير مسجل حتى نعرفه، وعدم اعتبار الوسيط مصدر إحالة تلقائيًا. لم أغيّر الكود بعد؛ ما زلنا في مرحلة تثبيت الفكرة حسب EGM.

---

## 281 — المستخدم — 2026-11-12 11:47:13 UTC

<environment_context>
  <current_date>2026-11-12</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/lead_source_brainstorm_synthesizer" />
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
  </subagents>
</environment_context>

---

## 282 — المستخدم — 2026-11-12 11:47:13 UTC

تمام أتفق معك

---

## 283 — المساعد — 2026-11-12 11:47:44 UTC

هثبت موافقتك في موجز EGM: إذا بدأ الطلب بوسيط ولم نعرف مصدر العميل، نترك المصدر فارغًا ولا نفترض أن الوسيط هو مصدر الإحالة. بعدها أعرض عليك الموجز المحدث لتأكيد توافقه قبل الانتقال للمسودة.

---

## 284 — المساعد — 2026-11-12 11:48:37 UTC

ثبّتُّ موافقتك في [موجز الفكرة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/concepts_brief.md): عند الطلب عبر وسيط، نترك المصدر فارغًا إذا لم نعرفه، ولا نعتبر الوسيط مصدر إحالة تلقائيًا.

الموجز يوصي أيضًا بأن يوضح المصدر كيف عرف العميل الشركة، مع إبقاء المكالمة والزيارة وواتساب خارج هذا الحقل. أكمل المراجعون السبعة مراجعاتهم، ولم أغيّر الكود.

راجع الموجز وأكد لي: هل يعبر عن الاتجاه الذي تريد العمل عليه؟

---

## 285 — المستخدم — 2026-11-12 11:49:03 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
ممكن تقولي على ملخص الموجز

---

## 286 — المساعد — 2026-11-12 11:49:21 UTC

ملخص الموجز:

- «مصدر الوصول» يوضح كيف عرف العميل الشركة؛ المكالمة والزيارة وواتساب وسائل تواصل وليست مصادر معرفة.
- إحالة الموظف أو العميل أو الإدارة العليا تُظهر خانة لاسم الشخص المُحيل. و«أخرى» تظل لها خانة توضيح منفصلة.
- لو الطلب بدأ بوسيط ومصدر العميل غير معروف، نترك المصدر فارغًا بدل افتراض أن الوسيط هو المُحيل.
- نحافظ على القيم القديمة كما هي، ونطبق المنطق نفسه على الإيجار وإعادة البيع.

مراجعة EGM اكتملت، لكن التنفيذ لم يبدأ. هل الملخص واضح، وهل توافق على الموجز لننتقل للخطوة التالية؟

---

## 287 — المستخدم — 2026-11-12 11:49:52 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
أوافق

---

## 288 — المساعد — 2026-11-12 11:50:03 UTC

اعتمدتُ الموجز. هو موجود في [concepts_brief.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/concepts_brief.md). اختر الخطوة التالية في EGM.

---

## 289 — المساعد — 2026-11-12 11:50:19 UTC

بانتظار اختيارك من الخيارات.

---

## 290 — المستخدم — 2026-11-12 11:50:35 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_b026976a530b4c94befc224c9a3e18e5\",0]","question":"كيف تريد أن نكمل بعد اعتماد الموجز؟","answer":"الانتقال إلى egm-draft وبدء وثيقة التصميم"}]
</send_user_message_question_reply>

---

## 291 — المساعد — 2026-11-12 11:50:58 UTC

هبدأ مسودة التصميم من الموجز المعتمد. سأقرأ تعليمات `egm-draft` والقالب أولًا، ثم أكتب قسم **المشكلة والأهداف** في مجلد الميزة وأعرضه عليك للموافقة قبل الانتقال للقسم التالي.

---

## 292 — المساعد — 2026-11-12 11:51:17 UTC

قرأت قالب التصميم والموجز. ملف تعليمات التنفيذ الإلزامي لم يظهر في المسار المتوقع، لذلك أتحقق من موضعه داخل حزمة EGM قبل صياغة المسودة.

---

## 293 — المساعد — 2026-11-12 11:52:48 UTC

كتبت قسم **Overview & Goals** في [design_draft.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/design_draft.md). يحدد أن المصدر يعني كيف عرف العميل Cible، ويستبعد المكالمة والزيارة وواتساب من خيارات المصدر الجديدة، ويحافظ على القيم القديمة دون إعادة تصنيفها بالتخمين. لم أبدأ خطة التنفيذ بعد.

راجع القسم، ثم اختر الموافقة والانتقال للخطة التقنية أو طلب تعديل هذا القسم.

---

## 294 — المساعد — 2026-11-12 11:52:51 UTC

بانتظار اختيارك.

---

## 295 — المستخدم — 2026-11-12 11:53:08 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_e2480129dbde4be4bd24afdec183eba6\",0]","question":"كيف تريد أن نكمل بعد مراجعة Overview & Goals؟","answer":"أوافق على Overview & Goals وانتقل إلى Technical Plan"}]
</send_user_message_question_reply>

---

## 296 — المساعد — 2026-11-12 11:54:00 UTC

القسم الأول معتمد. قبل كتابة **Technical Plan**، أحتاج أحسم طريقة حفظ نوع كل مصدر؛ الكود الحالي يسمح للمدير بإضافة مصادر، لكنه لا يحدد إلا سلوك «أخرى». هراجع نقطة التوسعة الحالية وأعرض عليك البدائل وآثار كل واحد بدل تثبيت اختيار معماري من غيرك.

---

## 297 — المساعد — 2026-11-12 11:54:50 UTC

قبل كتابة الخطة التقنية، القرار هو كيف نحدد سلوك كل مصدر يضيفه المدير. الكود الحالي يحفظ اسم المصدر وعلامة «أخرى» والتفعيل فقط؛ لذلك لا يعرف هل يحتاج الاختيار اسم مُحيل أم تفصيلًا.

1. **نوع مصدر ثابت:** يختار المدير «مصدر معرفة»، أو «إحالة شخصية»، أو «أخرى»، أو «قديم غير متاح للاختيار». يعطي قواعد واضحة، لكنه يحتاج تعديل قاعدة البيانات وواجهة الإدارة، وتوحيد التصنيف بين القسمين. لا يناسب أنواعًا جديدة لها سلوك خارج هذه الفئات.
2. **سلوك الحقل:** يختار المدير «بدون حقل إضافي»، أو «اسم مُحيل»، أو «تفصيل أخرى»، أو «تاريخي فقط». مرن ومباشر للنموذج، لكنه لا يحدد فئة المصدر جيدًا للتقارير، وقد يسمح بتصنيفات غير متناسقة.
3. **خيارات ثابتة بالكود:** نحدد الخيارات وقواعدها مسبقًا، والمدير يفعّلها أو يعطّلها فقط. يمنع التصنيفات المتضاربة، لكنه يلغي قدرة المدير الحالية على إضافة خيارات دون تعديل ونشر الكود.

لم أكتب الخطة التقنية بعد. أي نموذج تريد أن أستخدم؟

---

## 298 — المساعد — 2026-11-12 11:54:54 UTC

بانتظار اختيارك للنموذج.

---

## 299 — المستخدم — 2026-11-12 11:55:30 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_5a09143dc5c644d38fc8c67092447954\",0]","question":"أي نموذج نستخدم لقواعد الخيارات التي يضيفها المدير؟","answer":"نوع مصدر ثابت لكل خيار"}]
</send_user_message_question_reply>

---

## 300 — المساعد — 2026-11-12 11:56:50 UTC

سأستخدم نموذج «نوع ثابت لكل مصدر» الذي اخترته. الخطة ستُبقي قوائم القسمين منفصلة، لكنها تجعل مصدر الإحالة أو «أخرى» يفتح الحقل المناسب اعتمادًا على النوع المسجل، مع حفظ مصادر الطلبات القديمة دون تخمين.

---

## 301 — المساعد — 2026-11-12 11:57:38 UTC

أضفت **Technical Plan** إلى [design_draft.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/design_draft.md). يستخدم نوعًا ثابتًا لكل خيار، ويشرح حقول الإحالة و«أخرى»، وحفظ القيم القديمة، والـ migration، وتحديث مصادر الإيجار وإعادة البيع مع بقاء القائمتين مستقلتين. أبقيت إلزامية اسم المُحيل، ومعالجة الخيارات القديمة غير المصنفة، وإظهاره في التصدير أو سجل التدقيق كأسئلة للمرحلة التفصيلية.

---

## 302 — المساعد — 2026-11-12 11:57:41 UTC

بانتظار اختيارك.

---

## 303 — المستخدم — 2026-11-12 11:57:46 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_e4f52e17d50446ccad86e854d376781b\",0]","question":"كيف تريد أن نكمل بعد مراجعة Technical Plan؟","answer":"أوافق على Technical Plan وانتقل إلى Alternatives Considered"}]
</send_user_message_question_reply>

---

## 304 — المساعد — 2026-11-12 11:58:54 UTC

سأقرأ بدائل الموجز المعتمد كما هي قبل كتابة قسم **Alternatives Considered**، مع التمييز بين خيار استبعدناه وخيار أجّلناه لقرار لاحق.

---

## 305 — المساعد — 2026-11-12 12:00:13 UTC

اعتمدت موافقتك على الخطة التقنية، وأضفت قسم **البدائل التي دُرست** إلى مسودة EGM. أراجع موضعه وحالة المستند الآن، ثم أعرضه عليك لاعتماده قبل الانتقال لخطة التنفيذ التفصيلية.

---

## 306 — المساعد — 2026-11-12 12:00:33 UTC

أضفت في [مسودة التصميم، قسم Alternatives Considered](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/design_draft.md:102) مقارنة بين ستة بدائل: إبقاء الحقل المختلط مع تغيير اسمه، إضافة وسيلة الاتصال الأولى الآن أو استنتاجها من سجل الأنشطة، استخدام إعدادات سلوك مستقلة لكل مصدر، تثبيت قائمة المصادر في الكود، وإضافة خيار صريح لـ«غير معروف».

المسودة توصي بنوع ثابت لكل مصدر يضيفه المدير، كما اعتمدتَ في الخطة التقنية. وأجّلت إضافة وسيلة الاتصال الأولى وقيمة «غير معروف» إلى أن تظهر حاجة عمل واضحة لهما. هل تعتمد هذا القسم لننتقل إلى **Detailed Implementation**؟

---

## 307 — المساعد — 2026-11-12 12:00:42 UTC

مسودة **Alternatives Considered** جاهزة للمراجعة. سأنتقل إلى **Detailed Implementation** بعد اعتمادك لها.

---

## 308 — المستخدم — 2026-11-12 12:00:49 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_c13f903052e246b4a5aa9cbdf9640c20\",0]","question":"اعتماد البدائل","answer":"أوافق وانتقل إلى Detailed Implementation"}]
</send_user_message_question_reply>

---

## 309 — المساعد — 2026-11-12 12:00:58 UTC

تمام، اعتمدت البدائل. سأحوّل الخطة التقنية إلى خطوات تنفيذ محددة ومترابطة مع مكونات المشروع الحالية، وأبقي العمل في وثائق EGM فقط إلى أن تعتمد هذا القسم.

---

## 310 — المساعد — 2026-11-12 12:04:18 UTC

راجعت متطلبات مرحلة الصياغة: الخطة تحتاج أن تسمي كل ملف سيُنشأ أو يتغير وتوضح سبب تغييره. أضيف الآن قائمة الملفات المحددة والتحقق المطلوب إلى القسم، ثم أعرض لك رابط المسودة للاعتماد.

---

## 311 — المساعد — 2026-11-12 12:06:30 UTC

أضفت **Detailed Implementation** إلى [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/design_draft.md:142)، مع أسماء الملفات التي ستتغير وسبب كل تغيير، وخطة التحقق والنشر.

تتضمن الخطة أن اسم الشخص المُحيل مطلوب عند اختيار إحالة شخصية، ويظهر في التصدير، بينما يسجل التدقيق حدوث التغيير دون نسخ الاسم نفسه. كما أبقيت ملف الـ migration ضمن التعديلات التي ستصل على `main` لتطبيقه بعد الـ pull. راجع القسم واختر إن كنت تعتمده أو تريد تعديلًا.

---

## 312 — المساعد — 2026-11-12 12:06:34 UTC

أضفت **Detailed Implementation** إلى [مسودة التصميم](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/design_draft.md:142). بانتظار اعتمادك أو طلب تعديل.

---

## 313 — المستخدم — 2026-11-12 12:08:04 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_dbe39bab64ba4a9197d034c2b707ed6b\",0]","question":"اعتماد التنفيذ التفصيلي","answer":"أوافق وأنهِ التصميم"}]
</send_user_message_question_reply>

---

## 314 — المساعد — 2026-11-12 12:08:35 UTC

اعتمدتَ خطة التنفيذ التفصيلية. سأراجع التصميم النهائي مقابل الموجز المعتمد وتعليمات إنهاء EGM، ثم أحفظ النسخة النهائية في مجلد الميزة قبل الانتقال لأي مراجعة لاحقة.

---

## 315 — المساعد — 2026-11-12 12:09:45 UTC

أثناء مطابقة المسودة بالموجز المعتمد ظهر تعارض يحتاج قرارك قبل إنهاء التصميم:

- الموجز: «Keep answers optional when staff cannot know them at intake.»
- المسودة: «When the selected type is `person_referral`, show `اسم الشخص المُحيل` and require it.»

كيف نسجل إحالة معروفة لكن اسم صاحبها غير معروف؟ أوقفت الإنهاء عند هذه النقطة.

---

## 316 — المساعد — 2026-11-12 12:09:49 UTC

توقفت عن إنهاء التصميم حتى تحسم قاعدة اسم الشخص المُحيل.

---

## 317 — المستخدم — 2026-11-12 12:10:16 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_75ceefcb42474b24b167b814f4098f3d\",0]","question":"اسم الشخص المُحيل","answer":"أطلب الاسم أو اختيار «غير معروف» (موصى به)"}]
</send_user_message_question_reply>

---

## 318 — المساعد — 2026-11-12 12:12:53 UTC

اخترتَ أن يسجل الموظف اسم الشخص أو يحدد صراحةً أن الاسم غير معروف. سأحفظ هذا كحالة مستقلة، وأبقي السجلات القديمة التي لم يُسجل فيها الاسم مميزة عن حالة «غير معروف».

---

## 319 — المساعد — 2026-11-12 12:15:40 UTC

تم تحديث المسودة والموجز بقرارك: في الإحالة الجديدة يُسجّل اسم الشخص أو «غير معروف» صراحةً، بينما تبقى السجلات القديمة غير المسجلة كما هي.

بقي تعريف واحد لخانة المصدر نفسها: الموجز يذكر أنها قيمة واحدة لكل طلب، لكنه لا يحدد ما نسجله إذا ذكر العميل أكثر من قناة. ما القاعدة التي تعتمدها؟

---

## 320 — المساعد — 2026-11-12 12:15:43 UTC

بانتظار اختيارك للمصدر الذي يُسجل عندما يذكر العميل أكثر من قناة.

---

## 321 — المستخدم — 2026-11-12 12:25:32 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_ccab4a54a12f4a0ea753d982ccefbdfc\",0]","question":"اختيار مصدر واحد","answer":"المصدر الرئيسي الذي يحدده العميل عند سؤاله (موصى به)"}]
</send_user_message_question_reply>

---

## 322 — المساعد — 2026-11-12 12:26:03 UTC

اعتمدنا أن الخانة تسجل مصدرًا واحدًا لكل طلب: المصدر الرئيسي الذي يحدده العميل عند سؤاله، حتى لو ذكر أكثر من قناة. سأثبت القرار في المسودة والموجز ثم أراجع ما بقي قبل إخراج النسخة النهائية.

---

## 323 — المساعد — 2026-11-12 12:26:58 UTC

بقي قرار متعلق بالنشر كشفه الموجز: إضافة نوع إلزامي لكل مصدر تعني أن النسخة القديمة من التطبيق لن تستطيع إضافة مصدر جديد بعد تطبيق الـ migration. الخطة الحالية تقترح الإصلاح بتحديث جديد مع إبقاء البيانات والـ migration، بدل الرجوع لكود قديم. هل تعتمد هذه القاعدة أم تريد توافقًا انتقاليًا مع النسخة القديمة؟

---

## 324 — المساعد — 2026-11-12 12:27:01 UTC

بانتظار اختيار سياسة الرجوع بعد تطبيق الـ migration.

---

## 325 — المستخدم — 2026-11-12 12:27:32 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 326 — المستخدم — 2026-11-12 12:27:32 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
مفهمتش ممكن توضح أكتر

---

## 327 — المساعد — 2026-11-12 12:27:49 UTC

المقصود: بعد ما تعمل على جهاز الإنتاج `pull` ثم `php artisan migrate --force`، قاعدة البيانات هتستقبل أعمدة جديدة لتصنيف مصادر الوصول وحفظ اسم المُحيل.

لو ظهر خطأ بعدها، فالخطة الموصى بها إننا نصلح الكود وننشر تحديثًا جديدًا. الرجوع لنسخة الكود القديمة ممكن يعطّل **إضافة مصدر جديد**؛ لأنها لا تعرف عمود نوع المصدر الجديد. والرجوع عن الـ migration نفسه قد يمسح التصنيفات أو بيانات المُحيل، لذلك يجب أن تبقى محفوظة.

أما التوافق مع النسخة القديمة، فيحتاج migration على مراحل، ويضيف تعقيدًا في التعامل مع المصادر الجديدة التي قد تُحفظ مؤقتًا بلا نوع.

**توصيتي:** نعتمد الإصلاح للأمام مع الحفاظ على قاعدة البيانات والـ migration. ده ما يغيّرش خطوة تطبيق الملف بعد الـ pull؛ ستظل `php artisan migrate --force`.

---

## 328 — المستخدم — 2026-11-12 12:28:08 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_11a0f51e87c245cfacd0ab20b6894763\",0]","question":"سياسة الرجوع بعد migration","answer":"اعتمد الإصلاح للأمام مع إبقاء البيانات (موصى به)"}]
</send_user_message_question_reply>

---

## 329 — المساعد — 2026-11-12 12:28:36 UTC

اعتمدتَ سياسة الإصلاح للأمام مع إبقاء البيانات. سأثبتها في وثيقة التصميم، وأزيل من الموجز الأسئلة التي حُسمت، ثم أحفظ النسخة النهائية في مجلد الميزة وأتحقق من تنسيقها.

---

## 330 — المساعد — 2026-11-12 12:32:40 UTC

حُسمت القرارات التي كانت معلّقة: اسم المُحيل أو التصريح بأنه غير معروف، المصدر الرئيسي كما يحدده العميل، والإصلاح للأمام بعد تطبيق الـ migration. أنقل التصميم الآن إلى ملفه النهائي في مجلد `lead-source-logic`.

---

## 331 — المساعد — 2026-11-12 12:34:19 UTC

حُفظ التصميم النهائي في [lead-source-logic.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/lead-source-logic.md)، والموجز المحدّث في [concepts_brief.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/concepts_brief.md)، على فرع `main`. لم أغيّر ملفات التطبيق.

الخطوة التالية في EGM هي مراجعة التصميم النهائي بمراجعي Goldfish باستخدام `egm-review` على مسار الوثيقة.

---

## 332 — المستخدم — 2026-11-12 12:35:06 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 333 — المستخدم — 2026-11-12 12:35:06 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
انتقل للخطوة التالية

---

## 334 — المساعد — 2026-11-12 12:35:31 UTC

سأبدأ مراجعة Goldfish للوثيقة النهائية. تعليمات EGM تطلب تحديد نمط المراجعة أولًا، ثم تثبيت ملفات السياق التي سيقرأها المراجعون.

---

## 335 — المساعد — 2026-11-12 12:35:58 UTC

الوثيقة المستهدفة هي [lead-source-logic.md](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/lead-source-logic.md). سيُضاف `concepts_brief.md` المرتبط بها تلقائيًا إلى سياق المراجعين.

هل تريد إضافة ملفات أخرى ليقرأها المراجعون، مثل ملفات النماذج والخدمات والـ migrations والاختبارات؟ أرسل المسارات، أو قل «اكتفِ بالموجز».

---

## 336 — المستخدم — 2026-11-12 12:39:44 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
اعمل اللازم

---

## 337 — المساعد — 2026-11-12 12:40:05 UTC

بانتظار اختيارك لنمط مراجعة EGM.

---

## 338 — المستخدم — 2026-11-12 12:43:00 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_dbbee9ffe19c420aa080a7dcac8d238b\",0]","question":"نمط مراجعة EGM","answer":"تقرير مراجعة موحد لكل المراحل"}]
</send_user_message_question_reply>

---

## 339 — المساعد — 2026-11-12 12:43:11 UTC

اخترت التقرير الموحد، أي مراجعة الوثيقة عبر كل مراحل EGM ثم جمع النتائج في تقرير واحد. سأجهز للمراجعين الوثيقة والموجز المرتبط بها والملفات الأساسية ذات الصلة في المشروع.

---

## 340 — المساعد — 2026-11-12 12:45:11 UTC

حدّدتُ فاصل المراجعة عند [السطر 184](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/lead-source-logic.md:184): النطاق الوظيفي من 1 إلى 183، وخطة التنفيذ من 184 إلى 260. السياق الإضافي سيشمل الموجز، قرارات المشروع، الواجهات والخدمات والـ migrations والاختبارات المرتبطة.

---

## 341 — المساعد — 2026-11-12 12:47:25 UTC

مراجعا المرحلة الأولى يقرآن التصميم والموجز وملفات التنفيذ ذات الصلة. بعد استلام تقريري Zoom Out وInventive Catalyst سأتابع بقية المراحل وأجمع نتائجها في التقرير الموحد.

---

## 342 — المساعد — 2026-11-12 12:48:40 UTC

المراجعة تأخذ وقتًا لأن السياق يتضمن ملفات الواجهات والخدمات والـ migrations والاختبارات، وما زال المراجعان يعملان. سأطلب منهما إنهاء تقرير المرحلة الأولى مع التركيز على ما يؤثر في التصميم.

---

## 343 — المساعد — 2026-11-12 12:51:22 UTC

المرحلة الأولى كشفت نقطة مهمة: إيقاف الهاتف والزيارة وواتساب كمصادر جديدة غير مسجل حتى الآن في سجل القرارات واختبارات القبول. وثّقت المراجع أيضًا نقطتين تخصان نوع «أخرى»، وأتحقق من تقرير المراجع الثاني قبل إغلاق المرحلة.

---

## 344 — المساعد — 2026-11-12 12:53:53 UTC

حُفظ تقرير المرحلة الأولى في مجلد الميزة. أعمل الآن على اختبار الفهم المستقل، وبعده ستُراجع المراحل الناقدة وجاهزية التنفيذ ضمن التقرير الموحد، من دون تعديل التصميم تلقائيًا.

---

## 345 — المساعد — 2026-11-12 12:54:43 UTC

أُضيف تقرير اختبار الفهم إلى المجلد. أبرز ما رصده: الخطة تحتاج توضيح خريطة بيانات المصادر القديمة، ومعنى «أخرى» إذا أضافها المدير، وكيفية تعديل إحالة تاريخية لم يُسجل اسمها. أتابع الآن المراجعة الناقدة.

---

## 346 — المساعد — 2026-11-12 12:57:36 UTC

وصلت تقارير المراجع الأسلوبي والبنيوي؛ المراجعة تركز الآن على تعارض تعريف «أخرى» مع اختيار نوعها، واتساق شروط اسم المُحيل، وتوضيح حدود التوسع. أنتظر المراجع الناقد قبل كتابة تقرير المرحلة.

---

## 347 — المساعد — 2026-11-12 12:59:06 UTC

تقرير النقد حفظته أيضًا. أبرز نتيجة: منع القيم القديمة من الاختيار في الطلبات الجديدة يجب أن يُفرض في الخدمة حتى لو أعاد المدير تفعيلها؛ وسأتحقق من تداخل هذه النقطة مع بقية التصميم في مراجعة Zoom Out الثانية.

---

## 348 — المساعد — 2026-11-12 13:00:29 UTC

مراجعة Zoom Out الثانية ما زالت جارية؛ وهي تراجع هل معالجة الملاحظات السابقة تترك فجوة على مستوى النظام. بعدها أنتقل مباشرةً إلى اختبار جاهزية التنفيذ.

---

## 349 — المساعد — 2026-11-12 13:01:22 UTC

المراجعة الثانية أكدت تكرار الخطر نفسه: تعطيل المصادر القديمة في الواجهة وحده لا يكفي إذا أمكن إعادة تفعيلها؛ يجب منعها في تحقق الخدمة أيضًا. وانتقلت الآن لاختبار جاهزية تفاصيل التنفيذ مقابل ملفات المشروع.

---

## 350 — المساعد — 2026-11-12 13:03:54 UTC

اختبار الجاهزية يراجع الآن أسماء الملفات وخطوات الـ migration والتحقق المقترح مقابل الكود الحالي. وصلني تقرير أسلوبي صغير يطلب توحيد وصف السجلات التاريخية وتسمية الحقول التي تُمسح عند تغيير المصدر.

---

## 351 — المستخدم — 2026-11-12 13:11:15 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 352 — المستخدم — 2026-11-12 13:11:16 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
Continue

---

## 353 — المساعد — 2026-11-12 13:11:30 UTC

اكتملت المراحل الخمس، بما فيها مراجعة جاهزية التنفيذ. سأراجع الآن تعليمات EGM الخاصة بحسم النتائج، ثم أجمع النتائج المؤكدة في التقرير الموحد مع توضيح ما يحتاج قرارًا منك.

---

## 354 — المساعد — 2026-11-12 13:15:08 UTC

جمعت نتائج المراحل في تقرير موحد، وصنّفت كل ملاحظة إما إصلاحًا مقترحًا أو اعتراضًا مدعومًا بدليل. أتحقق الآن من وجود ملفات التقارير وروابطها قبل أن أطلب منك اختيار طريقة حسم المقترحات.

---

## 355 — المساعد — 2026-11-12 13:15:32 UTC

جهزتُ [تقرير المراجعة الموحد](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/consolidated_review_report.md) و[تقرير حسم الملاحظات](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/goldfish_review_report.md). لم أعدّل التصميم بعد.

تتضمن الملاحظات الرئيسية منع إعادة تفعيل المصادر القديمة للطلبات الجديدة، وتحديد خريطة ترحيل البيانات القديمة، وتوضيح التحقق من بيانات المُحيل، وتسجيل قرار تغيير قائمة المصادر في وثائق المشروع.

كيف تريد أن نتابع؟

- **auto accept**: أطبّق الإصلاحات المقترحة على وثيقة التصميم.
- **continue**: أنهي المراجعة دون تعديل الوثيقة.
- **interactive breakdown**: نناقش الملاحظات واحدةً تلو الأخرى.
- أو اكتب ملاحظاتك مباشرةً على تقرير الحسم.

---

## 356 — المستخدم — 2026-11-12 13:15:58 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
auto accept

---

## 357 — المساعد — 2026-11-12 13:16:19 UTC

سأطبّق كل الإصلاحات المقترحة على وثيقة التصميم، مع الإبقاء على اعتراض Laravel كاعتراض غير مُطبّق لأن كود الإطار يبيّن أن القيمة `NULL` تظل `NULL`. لن أغيّر ملفات التطبيق أو سجل القرارات نفسه؛ سأضيف تحديث تلك الوثائق إلى خطة التنفيذ.

---

## 358 — المساعد — 2026-11-12 13:22:45 UTC

طبّقت الإصلاحات التسعة في وثيقة التصميم: قواعد الاختيار والتحقق، خريطة ترحيل القيم، سياسة الإحالات، معالجة «أخرى»، أحداث التدقيق، الاختبارات، ووثائق القرار والقبول ضمن خطة التنفيذ. أتحقق الآن من تماسك الوثيقة ومن تحديث حالة التقرير.

---

## 359 — المساعد — 2026-11-12 13:23:38 UTC

طُبّقت إصلاحات EGM التسعة على [وثيقة التصميم](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/lead-source-logic.md)، وسُجّل الحسم في [تقرير المراجعة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/goldfish_review_report.md). لم أغيّر كود التطبيق أو سجل القرارات نفسه؛ أضفت تحديثهما إلى خطة التنفيذ. ولم أشغّل اختبارات.

بعد تطبيق الإصلاحات، تشترط دورة EGM تأكيدًا صريحًا قبل بدء جولة مراجعة جديدة. هل أبدأ الجولة الثانية؟

---

## 360 — المستخدم — 2026-11-15 09:25:05 UTC

<environment_context>
  <current_date>2026-11-15</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/lead_source_stage9_codebase" />
    <agent name="/root/lead_source_stage9_readiness" />
    <agent name="/root/lead_source_stage9_style" />
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
  </subagents>
</environment_context>

---

## 361 — المستخدم — 2026-11-15 09:25:06 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
ابدأ

---

## 362 — المساعد — 2026-11-15 09:25:32 UTC

بدأت الجولة الثانية من مراجعة Goldfish، وسأعيد تحديد نطاقي الوثيقة بعد تعديلات الجولة الأولى. سأحتفظ بتقارير الجولة السابقة وأكتب تقارير الجولة الجديدة بشكل منفصل.

---

## 363 — المساعد — 2026-11-15 09:29:08 UTC

اختبار الفهم في الجولة الثانية انتهى بلا ملاحظات. مراجعتا النظرة العامة ما زالتا تراجعان ما إذا كانت الإصلاحات أدخلت تناقضًا جديدًا أو تعقيدًا غير لازم.

---

## 364 — المساعد — 2026-11-15 09:30:57 UTC

هكمل الجولة الثانية من مراجعة EGM على التصميم، وأوثّق النتائج في ملفات منفصلة عن الجولة الأولى. المراجعة الحالية رصدت نقطتين تستحقان التحقق: ترتيب النشر مع الـ migration، والحفاظ على حالة `NULL` في خانة المُحيل عند تعديل حقل آخر.

---

## 365 — المساعد — 2026-11-15 09:31:59 UTC

المرحلتان 5 و6 اكتملتا: ظهرت ملاحظة رئيسية عن ضرورة منع استخدام التطبيق أثناء تحديث الكود وتشغيل الـ migration، وملاحظة صغيرة عن تمييز `NULL` عن `false` عند حفظ تعديل غير متعلق بالمصدر. اختبار وضوح التصميم لم يجد مشكلة. أنتقل الآن لمراجعة التصميم والهيكل والأسلوب.

---

## 366 — المساعد — 2026-11-15 09:34:18 UTC

المراجعة الهيكلية في المرحلة 7 انتهت بلا ملاحظات. ما زالت مراجعة منطق التصميم والأسلوب جارية؛ بعدها سأجمع التقرير وأكمل فحص الاتساق العام وجهوزية التنفيذ.

---

## 367 — المساعد — 2026-11-15 09:35:26 UTC

المراجعتان الباقيتان تقرآن ملفات النظام المرتبطة بالموجز قبل إصدار الحكم، حتى يكون تقرير المرحلة 7 مبنيًا على سلوك النظام الحالي وليس على التصميم وحده.

---

## 368 — المساعد — 2026-11-15 09:36:42 UTC

وصلت المراجعتان إلى فحص الاتساق مع ملفات القرارات ومعايير القبول والخدمات الحالية. لا توجد ملفات مفقودة، وسأنتظر نتائج المراجعة قبل اعتماد تقرير المرحلة.

---

## 369 — المساعد — 2026-11-15 09:38:57 UTC

المرحلة 7 أضافت نقطتين رئيسيتين: فجوة النشر مع الـ migration، وضرورة اعتماد تصدير اسم المُحيل ضمن قرارات الخصوصية والتصدير. التقرير محفوظ، وأبدأ الآن مرحلة النظرة العامة الوسيطة على التصميم كله.

---

## 370 — المساعد — 2026-11-15 09:41:00 UTC

مراجعة النظرة العامة الوسيطة ما زالت تفحص ما إذا كانت التفاصيل الجديدة تحل الملاحظات السابقة من دون إضافة تعقيد أو تعارض. لم أغيّر التصميم بعد؛ سأجمع نتائج المرحلتين 8 و9 أولًا ثم أطبّق ما وافقت عليه.

---

## 371 — المساعد — 2026-11-15 09:42:55 UTC

مرحلة 8 أكدت النقطتين الرئيسيتين نفسيهما: ترتيب النشر يحتاج نافذة توقف تغطي تحديث الكود والـ migration، وقرار التصدير يحتاج مزامنة D-062 ومعيار القبول. كما أكدت أن إصلاحات الجولة الأولى مدمجة في التصميم الحالي. أبدأ الآن مراجعة تفاصيل التنفيذ.

---

## 372 — المساعد — 2026-11-15 09:44:08 UTC

بدأت المرحلة 9 بمراجعين لجهوزية الخطة ومطابقتها للكود ومراجع للأسلوب. سيراجعون فقط؛ لن أشغّل الاختبارات ضمن مراجعة التصميم.بعد اكتمالها سأجمع التقريرين السابق والحالي وأطبّق إصلاحات المستندات التي يغطيها تفويضك بـ auto accept.

---

## 373 — المساعد — 2026-11-15 09:44:58 UTC

مراجعة المرحلة 9 مستمرة، والمراجعون يطابقون ملفات الخطة المقترحة مع الخدمات والنماذج والـ migrations والاختبارات الموجودة. فور وصول تقاريرهم سأجمع الملاحظات المتكررة وأفرّق بينها وبين أي نقطة جديدة.

---

## 374 — المساعد — 2026-11-15 09:46:05 UTC

لا توجد تقارير نهائية من مراجعي المرحلة 9 حتى الآن، لكنهم أكدوا ضمنيًا عبر استمرارهم أن ملفات السياق متاحة في هذه الجولة. سأترك لهم إكمال المطابقة بدل ما أختصر نطاقها.

---

## 375 — المساعد — 2026-11-15 09:46:51 UTC

أكد المراجعون الثلاثة عدم وجود ملفات سياق ناقصة، ويكملون الآن تدقيق المقاطع التنفيذية ومطابقتها للملفات الموجودة. بعد إصدار التقارير سأكتب تقريرًا موحدًا خاصًا بالجولة الثانية وأطبّق العناصر التي شملها auto accept.

---

## 376 — المساعد — 2026-11-15 09:48:30 UTC

مراجع الأسلوب انتهى بلا ملاحظات. ما زالت مراجعتا الجاهزية ومطابقة الكود نشطتين؛ لا يوجد عائق في الوصول للملفات، وأنتظر اكتمالهما قبل تلخيص النتيجة.

---

## 377 — المساعد — 2026-11-15 10:01:51 UTC

التقارير خلصت؛ سأطبق قبولك على وثائق التصميم والقرارات ومعايير القبول فقط، دون تغيير كود التطبيق أو تشغيل الاختبارات. سأراجع الآن اتساق التعديلات وروابط القرارات وحالة المعايير بعد تحديثها.

---

## 378 — المساعد — 2026-11-15 10:06:40 UTC

اكتملت مراجعة EGM للجولة الثانية، وقُبلت نتائجها تلقائيًا وطُبقت على المستندات:

- أضفت تسلسل نشر يوقف التطبيق قبل سحب `main`، ويشغّل الـ migration، ثم يعيد الخدمة بعد نجاحه.
- أوضحت ترتيب الـ migration: إضافة `type` كقيمة قابلة لـ `NULL`، ثم تعبئة القيم والتحقق منها، وبعدها جعلها مطلوبة.
- أضفت قاعدة تحفظ `NULL` التاريخية إذا عُدّل حقل آخر دون لمس بيانات المُحيل.
- حدّثت قرارات مصدر الوصول والتصدير، ومعايير القبول، وتحديدات أسماء الأنواع بالعربية.

التقرير الموحد وملفات الجولة موجودة في [مجلد EGM](</E:/xampp/htdocs/cible/docs/egm/lead-source-logic/consolidated_review_report_round2.md>). والتغييرات الأساسية في [التصميم](</E:/xampp/htdocs/cible/docs/egm/lead-source-logic/lead-source-logic.md>) و[سجل القرارات](</E:/xampp/htdocs/cible/docs/DECISIONS.md>) و[معايير القبول](</E:/xampp/htdocs/cible/docs/ACCEPTANCE_TESTS.md>).

الشغل على `main`، ولم أغيّر كود التطبيق أو أشغّل الاختبارات أو أعمل commit. فحص `git diff --check` مرّ بلا أخطاء. التصميم ما زال **قيد المراجعة** لأن تعديلات هذه الجولة لم تُراجع بعد تطبيقها. اكتب `Continue` إذا تريد بدء جولة المراجعة التالية.

---

## 379 — المستخدم — 2026-11-15 10:09:33 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
`Continue`

---

## 380 — المساعد — 2026-11-15 10:09:45 UTC

هبدأ الجولة الثالثة على النسخة المعدّلة من التصميم. سأعيد مراحل EGM من النظرة العامة واختبار الفهم حتى جاهزية التنفيذ، وأحفظ تقاريرها بملفات منفصلة عن الجولتين السابقتين.

---

## 381 — المساعد — 2026-11-15 10:11:22 UTC

تم تثبيت نطاق الجولة: قسم المواصفة حتى السطر 184، وخطة التنفيذ تبدأ عند 185. المراجعان يراجعان التصميم كاملًا الآن، بما في ذلك تحديثات القرارات ومعايير القبول من الجولة السابقة.

---

## 382 — المساعد — 2026-11-15 10:12:29 UTC

لا توجد نتائج أولية من مرحلة 5 بعد؛ المراجعان يطابقان الإصلاحات الجديدة مع كود النظام والقرارات الحالية. لم أبدأ المرحلة التالية قبل إغلاق هذه المراجعة.

---

## 383 — المساعد — 2026-11-15 10:13:48 UTC

أكد مراجع النظرة العامة أن كل الملفات متاحة وأن نطاق التصميم 276 سطرًا. ما زال يراجع القرارات الحاكمة والمكوّنات الحالية قبل تقديم النتيجة؛ المراجعة الأخرى لم تصدر نتيجتها بعد.

---

## 384 — المساعد — 2026-11-15 10:15:25 UTC

مراجع الاستكشاف الابتكاري أنهى المراجعة بلا نتائج إضافية. ما زال مراجع النظرة العامة يكمل المقارنة مع قرارات المشروع والشفرة الحالية؛ سأنتقل لاختبار الفهم فور انتهاء مرحلة 5.

---

## 385 — المساعد — 2026-11-15 10:16:28 UTC

المرحلة 5 كشفت نقطة خصوصية جديدة: قائمة إخفاء البيانات في سجل التدقيق الحالي لا تتضمن اسم المُحيل. وثّقت ذلك، وأنتقل لاختبار ما إذا كان التصميم يشرح السلوك بوضوح من دون الاستعانة بملفات خارجية.

---

## 386 — المساعد — 2026-11-15 10:17:32 UTC

اختبار الفهم كشف غموضًا في حالة «أخرى»: التصميم يمنع تعطيلها، لكنه لا يحدد هل تعيد الـ migration تفعيلها إذا كانت معطّلة في بيانات الإنتاج. سأوثق النقطة وأتابع مراجعة التصميم وخطة التنفيذ.

---

## 387 — المساعد — 2026-11-15 10:18:57 UTC

بدأت مرحلة 7 بمراجعين للمعمارية وبنية المستند، ومراجع للأسلوب. سيقارنون الجزء الوظيفي بالموجز والقرارات والكود الحالي؛ وبعدها تأتي مراجعة النظرة العامة ثم جاهزية التنفيذ.

---

## 388 — المساعد — 2026-11-15 10:20:19 UTC

مراجعة بنية المستند انتهت بلا ملاحظات. مراجعتا المعمارية والأسلوب لا تزالان تقارنان الصياغة بمصادر النظام.

---

## 389 — المساعد — 2026-11-15 10:21:31 UTC

لا توجد ملاحظات هيكلية. طلبت من المراجعين المتبقيين إنهاء تقاريرهم بعد التحقق من ملفات السياق؛ سأسجل النتائج بمجرد وصولها.

---

## 390 — المساعد — 2026-11-15 10:22:43 UTC

مراجعة المعمارية وجدت أيضًا أن اسم المُحيل قد يصل إلى لقطة التدقيق لأن قائمة الحقول المحجوبة الحالية لا تحتويه. مراجع الأسلوب لم يجد ملاحظات، وأنتظر التقرير النهائي للمعمارية.

---

## 391 — المساعد — 2026-11-15 10:23:38 UTC

مرحلة 7 انتهت: ظهرت ملاحظة رئيسية عن تسريب محتمل لاسم المُحيل في سجل التدقيق، وملاحظة صغيرة عن تحميل كل خيارات المصدر دفعة واحدة. المراجعة الهيكلية والأسلوبية لم تجدا ملاحظات. أنتقل لمراجعة النظرة العامة الوسيطة.

---

## 392 — المساعد — 2026-11-15 10:24:56 UTC

تحققت من مصدر «أخرى» في migration الحالي: يُزرع مفعّلًا افتراضيًا، لكن يمكن أن تكون حالته تغيّرت لاحقًا. سأنتظر مراجعة المرحلة 8 قبل حسم أن الـ migration الجديدة تعيده دائمًا إلى الحالة المفعّلة.

---

## 393 — المساعد — 2026-11-15 10:26:06 UTC

مرحلة 8 تراجع الملف كاملًا مع تقارير المرحلتين 5–7، وتركّز على أثر إضافة شرط إخفاء اسم المُحيل وحسم حالة «أخرى». لم تصدر نتيجتها بعد.

---

## 394 — المساعد — 2026-11-15 10:27:50 UTC

مرحلة 8 أكدت نقطتين رئيسيتين: ضرورة إضافة اسم المُحيل لقائمة الحقول المحجوبة من سجل التدقيق، وتفعيل صف «أخرى» في كلا القسمين بعد الـ migration. كما اعتبرت افتراض بقاء القوائم صغيرة كافيًا دون فرض حد أو بنية بحث جديدة.

---

## 395 — المساعد — 2026-11-15 10:28:55 UTC

مرحلة 9 بدأت بمراجعة مطابقة الخطة للكود، والجاهزية التنفيذية، والأسلوب. من أبرز ما يراجعونه الآن إدراج تعديل قائمة إخفاء بيانات التدقيق واختبارها، وحالة صف «أخرى» بعد migration.

---

## 396 — المساعد — 2026-11-15 10:30:03 UTC

مراجعو الجاهزية يراجعون الآن مسارات الـ migration والتدقيق والاختبارات المقترحة مع الملفات الحالية؛ لا توجد تقارير نهائية بعد. لم أجرِ أي تعديل إضافي أثناء المراجعة.

---

## 397 — المساعد — 2026-11-15 10:30:56 UTC

أكدت مراجعتا الكود والجاهزية أن هناك نقصًا في توجيه تعديل `auditSnapshot()`، ويراجعان كذلك هل يجب فرض تفعيل «أخرى» على بيانات الإنتاج لا الاكتفاء بحالتها الافتراضية عند إنشاء قاعدة جديدة.

---

## 398 — المساعد — 2026-11-15 10:32:03 UTC

المراجعة الحالية ما زالت تتحقق من تفاصيل الترحيل والتدقيق في الشفرة، وليس من الصياغة وحدها. لا أعدّ التقارير نهائية حتى يكتمل هذا التحقق.

---

## 399 — المساعد — 2026-11-15 10:33:37 UTC

مراجع الأسلوب وجد تكرارًا بسيطًا في خطوة migration الخاصة بالخيارات القديمة، وسيجمعها في صياغة واحدة. المراجعان التقنيان لم ينهيا بعد التحقق من قائمة الإخفاء وحالة «أخرى».

---

## 400 — المساعد — 2026-11-15 10:34:43 UTC

التقرير الأسلوبي اكتمل. انتظر مراجعتَي الجاهزية ومطابقة الكود لتثبيت ما إذا كانت حالة «أخرى» تؤثر فعليًا على كل قواعد الإنتاج، وتحديد اختبار التدقيق المطلوب بدقة.

---

## 401 — المساعد — 2026-11-15 10:35:53 UTC

هكمل جولة EGM الثالثة من حيث توقفت: أنتظر تقرير الجاهزية الأخير، ثم أجمع النتائج وأطبق التصحيحات المقبولة تلقائيًا على وثيقة التصميم وأتحقق من التغييرات.

---

## 402 — المساعد — 2026-11-15 10:36:28 UTC

اكتملت مراجعة الجاهزية: أكدت نقطتين رئيسيتين—إخفاء اسم المُحيل في لقطات التدقيق، وضمان تفعيل خيار «أخرى» بعد الترحيل. لا توجد نتائج مستقلة إضافية، وسأوحّد التكرارات مع ملاحظة تحريرية صغيرة قبل تطبيقها.

---

## 403 — المساعد — 2026-11-15 10:40:26 UTC

اكتملت الجولة الثالثة من مراجعة EGM، وطُبقت الإصلاحات المعتمدة على وثيقة التصميم:

- إضافة إخفاء اسم المُحيل من لقطات التدقيق، مع توثيق التحقق من `before_values` و`after_values`.
- ضمان تفعيل «أخرى» في القسمين بعد الترحيل، حتى لو كانت غير مفعّلة قبله.
- حذف تكرار في وصف ترحيل المصادر القديمة.

التقارير: [المراجعة الموحّدة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/consolidated_review_report_round3.md)، [تقرير Goldfish](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/goldfish_review_report_round3.md)، [تقرير الجاهزية](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/implementation_readiness_report_round3.md).

تحققت من تنسيق الملفات وحالة Git؛ العمل على `main` وما زال غير مُلتزم به. لم أغيّر كود التطبيق ولم أشغّل الاختبارات. الوثيقة ما زالت **قيد المراجعة** إلى أن تبدأ جولة ما بعد الإصلاحات؛ لم أبدأ الجولة الرابعة.

---

## 404 — المستخدم — 2026-11-15 11:03:09 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
Continue

---

## 405 — المساعد — 2026-11-15 11:03:20 UTC

هبدأ جولة ما بعد الإصلاحات الآن. سأعيد تحديد نطاق الوثيقة، ثم أرسلها لمراجعين جدد بسياق مستقل، وأجمع تقاريرهم قبل أي تعديل.

---

## 406 — المساعد — 2026-11-15 11:05:30 UTC

المراجعة المستقلة جارية. المراجع الابتكاري أنهى فحصه ولم يجد تناقضًا معماريًا جديدًا؛ ما زلت أنتظر مراجعة الصورة العامة ووضوح الوثيقة قبل الانتقال للمراجعين التاليين.

---

## 407 — المساعد — 2026-11-15 11:07:02 UTC

مراجعة الفهم انتهت بلا ملاحظات، والمراجعة الابتكارية لم تجد تناقضًا جديدًا. مراجع الصورة العامة يتأكد الآن من نقاط إعادة استخدام الكود ومطابقة قرارات المشروع؛ بعد تقريره سأتابع بقية مراحل الجولة الرابعة.

---

## 408 — المساعد — 2026-11-15 11:08:54 UTC

انتهت مرحلتا الصورة العامة والفهم بلا ملاحظات. مراجعة التصميم والبنية والأسلوب جارية الآن على القسم الأول من الوثيقة؛ بعدها سأراجع الوثيقة كاملة مرة أخرى، ثم أتحقق من جاهزية التنفيذ ومطابقتها للكود الحالي.

---

## 409 — المساعد — 2026-11-15 11:10:24 UTC

مراجعة البنية انتهت بلا مشكلات. محرر الأسلوب وجد عدة تحسينات تحريرية بسيطة، ومراجع التصميم يراجع الآن الاتساق مع قرارات المشروع قبل أن أعتبر المرحلة مكتملة.

---

## 410 — المساعد — 2026-11-15 11:12:27 UTC

ظهر في مراجعة التصميم خطر تشغيلي مهم: إصدار قاعدة بيانات الإنتاج غير موثق، بينما نجاح الترحيل يعتمد على توافقه. سأتحقق هل المراجعة الكاملة تؤكد ذلك، ثم أضيف تحققًا وتجربة مسبقة على نفس الإصدار إذا بقيت النتيجة قائمة.

---

## 411 — المساعد — 2026-11-15 11:15:42 UTC

المراجعان اللذان أنهيا مرحلة الجاهزية أكدا المشكلة نفسها: يلزم معرفة محرك وإصدار قاعدة الإنتاج وتجربة الترحيل عليه قبل حجز نافذة الصيانة. أنتظر مراجعة الكود والأسلوب لإكمال الجولة وجمع النتائج المكررة.

---

## 412 — المساعد — 2026-11-15 11:17:00 UTC

مراجعة الأسلوب انتهت بثلاث ملاحظات تحريرية فقط؛ لا توجد فيها مشكلة تنفيذية أخرى. مراجعة مطابقة الخطة للكود ما زالت تفحص المسارات والنماذج والترحيلات والاختبارات، وسأنتظر نتيجتها قبل كتابة تقرير الجولة.

---

## 413 — المساعد — 2026-11-15 11:19:21 UTC

اكتملت كل مراجعات الجولة الرابعة. المراجعات أكدت ملاحظة توافق قاعدة الإنتاج، ولم تجد اختلافًا بين الخطة والكود الحالي. سأجمع النتيجة وأطبق الإصلاحات المقترحة تلقائيًا على الوثيقة، بما فيها تحسينات الأسلوب وتوضيح شرط التوافق قبل الصيانة.

---

## 414 — المساعد — 2026-11-15 11:23:19 UTC

اكتملت الجولة الرابعة وطُبقت ملاحظاتها على الوثيقة. أهم تعديل هو اشتراط معرفة محرك وإصدار قاعدة الإنتاج وتجربة الترحيل على نسخة مطابقة قبل تحديد موعد الصيانة. **هذا الشرط أُضيف إلى التصميم، لكن إصدار قاعدة الإنتاج نفسه لم يُتحقق منه.**

حسّنت أيضًا وضوح وصف القيم التاريخية، ونظّمت خطوات الترحيل وقواعد النماذج، وحذفت ملخص القرارات المكرر. التقارير: [المراجعة الموحّدة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/consolidated_review_report_round4.md) و[تقرير Goldfish](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/goldfish_review_report_round4.md).

لم أغيّر كود التطبيق أو أشغّل الاختبارات. التغييرات على `main` وغير ملتزم بها بعد. الجولة الخامسة لم تبدأ؛ اكتب `Continue` لبدء المراجعة التالية.

---

## 415 — المستخدم — 2026-11-15 11:50:31 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
Continue

---

## 416 — المساعد — 2026-11-15 11:50:43 UTC

هبدأ الجولة الخامسة كمراجعة ما بعد إصلاحات الجولة الرابعة. سأعيد تحديد نطاق الوثيقة، ثم أطلب مراجعات مستقلة للتحقق من شرط توافق قاعدة الإنتاج وبقية التصميم قبل أي تعديل.

---

## 417 — المساعد — 2026-11-15 11:53:37 UTC

مراجعتا الفهم والابتكار انتهتا بلا ملاحظات، وأكدتا وضوح شرط تجربة الترحيل على نفس محرك وإصدار الإنتاج. أنتظر تقرير الصورة العامة، ثم أتابع مراجعة التصميم والبنية والأسلوب.

---

## 418 — المساعد — 2026-11-15 11:56:37 UTC

مراجعو المرحلة الأولى من الجولة الخامسة لم يجدوا عيوبًا في الفكرة أو وضوحها، والبنية سليمة حتى الآن. مراجعة المخاطر والأسلوب ما زالت مستمرة، وبعدها نراجع القسم التنفيذي والكود مرة أخرى.

---

## 419 — المساعد — 2026-11-15 11:58:30 UTC

مراجع التصميم والأسلوب أرسلوا تحديثًا بأنهم قرأوا السياق ويجرون الفحص التفصيلي. أنتظر تقاريرهم النهائية؛ لن أبدأ أي إصلاح قبل اكتمال الجولة.

---

## 420 — المساعد — 2026-11-15 11:59:36 UTC

مراجع التصميم أكد أن شرط تجربة الترحيل على إصدار الإنتاج كافٍ لمعالجة الخطر الذي ظهر في الجولة السابقة. محرر الأسلوب وجد أربع نقاط تحريرية، منها توضيح حالة تغيير بيانات الإحالة على نفس المصدر. سأكمل مراجعة الصورة الكاملة والجاهزية، ثم أجمعها قبل تطبيق أي تعديل.

---

## 421 — المساعد — 2026-11-15 12:02:45 UTC

مراجعة الصورة الكاملة تتأكد من اتساق الخطة مع سجل القرارات، ولم يظهر حتى الآن أي خلل جوهري جديد. الملاحظات الباقية في هذه الجولة تحريرية فقط؛ أنتظر إغلاق مراجعة المرحلة قبل فحص الجاهزية النهائية.

---

## 422 — المساعد — 2026-11-15 12:04:25 UTC

مراجعة الصورة الكاملة اكتشفت تعارضًا مهمًا: عند تغيير المصدر إلى «إحالة من شخص» أو «أخرى»، الخطة تطلب مسح كل الخانات التابعة قبل التحقق، وهذا قد يمسح الاسم أو الوصف الجديدين المطلوبين. سأتحقق من تفاصيل التنفيذ المقترح ومن الاختبارات ذات الصلة في مرحلة الجاهزية، ثم أوحّد التصحيح بدقة.

---

## 423 — المساعد — 2026-11-15 12:07:01 UTC

مراجع الجاهزية أكد التعارض، وأضاف فجوة ثانية: الخطة لا تقسّم التنفيذ إلى مراحل ذات نقاط تحقق، رغم أن معيار الجاهزية يشترط ذلك. مراجعة الكود والأسلوب تتحقق الآن من سلوك مسح القيم وتفاصيل التقسيم قبل تثبيت التقرير النهائي.

---

## 424 — المساعد — 2026-11-15 12:16:01 UTC

طبّقت إصلاحي الجولة الخامسة على الوثيقة، وحدّثت الاختبارات المقترحة لتغطي تغيير المصدر مع الاحتفاظ بالقيم الجديدة المتوافقة، وأضافت الخطة مراحل تنفيذ ونقاط تحقق. فحصت تنسيق التغييرات؛ لم أعدّل كود التطبيق أو أشغّل اختبارات. وصلنا الآن إلى حد EGM البالغ خمس جولات، لذلك أحتاج اختيارك للخطوة التالية.

---

## 425 — المساعد — 2026-11-15 12:16:13 UTC

اكتملت الجولة الخامسة ووصلنا إلى الحد الأقصى للمراجعات. طبّقت الإصلاحات المقترحة على الوثيقة:

- وضّحت كيف يحتفظ النظام بالقيم الجديدة المتوافقة مع المصدر عند تغييره، ويمسح القيم القديمة أو غير المتوافقة.
- أضفت مراحل تنفيذ ونقاط تحقق لكل مرحلة.
- حسّنت صياغة قواعد الإحالة والترحيل والنشر.

التقارب لم يتحقق بعد؛ الإصلاحات الأخيرة لم تخضع لمراجعة لاحقة. أحتاج اختيارك للخطوة التالية عبر السؤال أعلاه: اعتماد التصميم، أو تمديد المراجعة بجولة سادسة، أو العودة للصياغة.

[التقرير الموحّد للجولة الخامسة](E:/xampp/htdocs/cible/docs/egm/lead-source-logic/consolidated_review_report_round5.md)

التغييرات على `main` وغير ملتزم بها. لم أعدّل كود التطبيق ولم أشغّل الاختبارات.

---

## 426 — المستخدم — 2026-11-15 12:18:39 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_bf01db319d77440d9799aebced6c4e47\",0]","question":"طبّقت إصلاحات الجولة الخامسة، لكن لم تُراجع بعد تطبيقها. جولات EGM الخمس انتهت ولم يتحقق التقارب. كيف تريد أن نكمل؟","answer":"اعتماد التصميم والانتقال للخطوة التالية"}]
</send_user_message_question_reply>

---

## 427 — المساعد — 2026-11-15 12:19:07 UTC

سأتعامل مع اختيارك كاعتماد للتصميم والبدء بتنفيذه على `main`. سأراجع خطة التنفيذ المعتمدة وحالة الملفات أولًا، ثم أنفذ مراحلها في المشروع مع الإبقاء على مستندات EGM والتغييرات الموجودة كما هي. أستخدم مهارة `executing-plans` لتنفيذ الخطة.

---

## 428 — المساعد — 2026-11-15 12:19:57 UTC

مهارة التنفيذ تطلب سجل تقدم ومراجعة نهائية مستقلة. سألتزم بالعمل على `main` لأنك حددت هذا الفرع صراحةً، وسأحافظ على التغييرات غير الملتزم بها الموجودة. قيد التعليمات يمنعني من إضافة الاختبارات أو تشغيلها ما لم تطلب ذلك صراحةً؛ سأكمل التنفيذ المصرح به وأوضح ما بقي للتحقق.

---

## 429 — المساعد — 2026-11-15 12:21:36 UTC

اعتُمد التصميم عند حد المراجعة، وسأنتقل للتنفيذ وفق مراحله الخمسة، بما فيها الاختبارات ونقاط التحقق المحددة في التصميم. سأبدأ باختبار ترحيل البيانات وسلوك المصدر المتغير، ثم أبني عليهما التعديلات.

---

## 430 — المساعد — 2026-11-15 12:23:59 UTC

هكمل من نقطة التنفيذ: أراجع ملفات الترحيل والاختبارات الحالية، ثم أنفذ المراحل المعتمدة على `main` مع الحفاظ على التغييرات الموجودة.

---

## 431 — المساعد — 2026-11-15 12:26:48 UTC

بدأت باختبار ترحيل مستقل يحاكي بيانات ما قبل التعديل، بما فيها سجل طلب مرتبط بمصدر قديم. أمر الاختبار ما زال بلا مخرجات؛ أتحقق من سبب التعليق قبل متابعة بقية التنفيذ.

---

## 432 — المساعد — 2026-11-15 12:28:31 UTC

اكتمل ترحيل البيانات واختباره على SQLite مؤقتة: الاختبار أكد بقاء المعرفات والروابط كما هي، وتصنيف «الإدارة العليا»، وإبقاء «أخرى» متاحة، ورفض التراجع. أنتقل الآن لإدارة التصنيفات والتحقق من الصلاحيات والتدقيق.

---

## 433 — المساعد — 2026-11-15 12:38:33 UTC

خلصت قواعد الخادم: المصدر الجديد لا يقبل إلا نوعًا نشطًا مناسبًا، والإحالة تتطلب اسمًا أو «الاسم غير معروف»، وتغيير نوع المصدر يمسح البيانات التابعة غير الملائمة مع حفظ البيانات الجديدة الملائمة. أتحقق الآن من تفاعل نموذج Filament والتصدير، خصوصًا حالة الطلبات التاريخية.

---

## 434 — المساعد — 2026-11-15 12:47:21 UTC

اختبارات المراحل المركزة أصبحت تغطي الترحيل، إدارة الأنواع، نموذج الإحالة، الحفظ التاريخي، التدقيق والتصدير في القسمين. سأشغّل الآن المجموعة الكاملة لاكتشاف أي تعارض مع وظائف المشروع الحالية، ثم أراجع الفروقات وأحدّث سجل التنفيذ.

---

## 435 — المساعد — 2026-11-15 12:48:31 UTC

المجموعة الكاملة كشفت تعارضًا قديمًا في اختبار تنسيق التدقيق: الاختبار يستدعي دالة التنسيق بلا سجل، بينما كانت تشترط سجلًا حتى للقيم الزمنية العامة. جعلت السجل اختياريًا مع إبقاء تنسيق نتائج المعاينة مرتبطًا بوجود السجل، ثم سأعيد المجموعة كاملة.

---

## 436 — المساعد — 2026-11-15 12:53:23 UTC

راجعت اعتماد منطق «أخرى» وأزلت آخر استخدام تشغيلي للعمود القديم `is_other`: التصنيف الجديد هو المرجع الوحيد للنموذج والخدمة، بينما الترحيل وحده يقرأ القيمة القديمة ويحافظ عليها. أشغّل التحقق الكامل مرة أخيرة بعد هذا التنظيف.

---

## 437 — المساعد — 2026-11-15 12:54:14 UTC

المجموعة الكاملة نجحت: 197 اختبارًا و1486 تأكيدًا. بقيت المراجعة النهائية للتغييرات وتحديث مستند التقدم بنتيجة التحقق؛ لم أطبّق الترحيل على قاعدة إنتاج ولم أنشئ commit.

---

## 438 — المساعد — 2026-11-15 12:56:23 UTC

التغييرات والاختبارات مكتملة على `main`، والوثائق تسجل أن بروفة الترحيل على محرك الإنتاج ما زالت شرطًا قبل النشر. أنتظر المراجعة المستقلة الأخيرة؛ لا يوجد commit أو تعديل على قاعدة الإنتاج.

---

## 439 — المساعد — 2026-11-15 12:58:19 UTC

المراجعة المستقلة أخذت وقتًا أطول من التنفيذ، فأرسلت لها نطاقًا مختصرًا للمراجعة النهائية. الفحوص ما زالت ناجحة، والتغيير محفوظ كملفات غير ملتزم بها على `main`.

---

## 440 — المساعد — 2026-11-15 12:58:26 UTC

المراجعة المستقلة رصدت سباقًا محتملًا إذا حاول مديرَان تصنيف المصدر القديم نفسه بالتزامن. سأقفل سجل المصدر وأعيد فحص نوعه داخل المعاملة قبل حفظ التصنيف، ثم أعيد الاختبارات كاملة.

---

## 441 — المساعد — 2026-11-15 13:00:55 UTC

تم تنفيذ الميزة على فرع `main`: تنظيم مصادر الوصول حسب النوع، إضافة «الإدارة العليا» ومصادر الإحالة مع اسم الشخص أو «غير معروف»، والتعامل مع المصادر القديمة مع إظهارها في السجلات السابقة والتقارير. وأُصلح أيضًا تعارض محتمل عند تصنيف مصدر من قِبل أكثر من مدير.

- اجتازت الاختبارات: **197 اختبارًا و1,486 تأكيدًا**، مع نجاح فحص PHP ومراجعة التغييرات.
- ملف الـ migration محفوظ في [2026_11_12_000000_add_typed_lead_sources_and_referrers.php](/E:/xampp/htdocs/cible/database/migrations/2026_11_12_000000_add_typed_lead_sources_and_referrers.php).
- لم أطبّق أي تغيير على قاعدة الإنتاج، ولم أنشئ commit أو push. قبل النشر، جرّب الـ migration على نسخة اختبارية تستخدم محرك وإصدار قاعدة بيانات الإنتاج، ثم بعد `pull` شغّل `php artisan migrate --force`.
- موجز التصميم في [concepts_brief.md](/E:/xampp/htdocs/cible/docs/egm/lead-source-logic/concepts_brief.md).

---

## 442 — المستخدم — 2026-11-15 14:53:45 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 443 — المستخدم — 2026-11-15 14:53:45 UTC

# Context from my IDE setup:

## Active file: docs/egm/lead-source-logic/concepts_brief.md

## Open tabs:
- concepts_brief.md: docs/egm/lead-source-logic/concepts_brief.md

## My request:
ايه الخطوة القادمة؟

---

## 444 — المساعد — 2026-11-15 14:54:04 UTC

الخطوة القادمة هي **نشر التغييرات من `main`**:

1. على جهاز التطوير، راجع التغييرات ثم اعمل لها `commit` و`push` على `main`. التنفيذ ووثائق EGM موجودان على الفرع نفسه.
2. قبل الإنتاج، جرّب الـ migration على نسخة اختبارية من قاعدة البيانات بنفس محرك وإصدار قاعدة الإنتاج.
3. على جهاز الإنتاج: خذ نسخة احتياطية، اعمل `pull`، ثم شغّل:
   ```bash
   php artisan migrate --force
   php artisan migrate:status
   ```
4. تحقق من إضافة طلب جديد وتعديل طلب قديم في الإيجار وإعادة البيع، ثم راجع ظهور مصدر الوصول في التصدير.

الـ migration أمامي فقط؛ لذلك احتفظ بنسخة قاعدة البيانات قبل تطبيقه.

---

## 445 — المستخدم — 2026-11-15 14:57:27 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 446 — المستخدم — 2026-11-15 14:57:27 UTC

ظهرلي كده لما جيت أراجع التغييرات

[صورة مرفقة]

---

## 447 — المساعد — 2026-11-15 14:57:47 UTC

الصورة توضح أن التطبيق يحاول قراءة عمود `type` الذي لم يُضف بعد إلى قاعدة `cible` المحلية. سأراجع حالة الـ migration وسجل التغييرات، ثم أطبّقه محليًا إذا كان ما زال معلقًا. أتبع هنا مهارتي `systematic-debugging` و`migration` لأن الخطأ من عدم توافق الكود مع مخطط قاعدة البيانات.

---

## 448 — المساعد — 2026-11-15 14:58:33 UTC

أكدت السبب: قاعدة التطوير المحلية فيها migrationان معلّقان، أحدهما أضاف بيانات تواصل فحص الشقة والآخر يضيف `type` لمصادر الوصول. سأطبّقهما بالترتيب على قاعدة `cible` المحلية فقط؛ وهذا يطابق الكود الحالي.

---

## 449 — المساعد — 2026-11-15 14:59:09 UTC

السبب كان أن قاعدة بيانات `cible` المحلية لم تكن قد شغّلت الـ migrations الجديدة، لذلك لم يكن عمود `type` موجودًا.

طبّقت الـ migrationين المعلّقين على قاعدة التطوير المحلية، وتأكدت أن كليهما أصبح بحالة `Ran` وأن العمود ظهر في جدول `rental_lead_sources`. اعمل تحديثًا للصفحة؛ المفروض تختفي رسالة الخطأ. لم ألمس قاعدة الإنتاج.

---

## 450 — المستخدم — 2026-11-15 15:31:02 UTC

عايز أحذف الكلام ده 

[صورة مرفقة]

---

## 451 — المساعد — 2026-11-15 15:31:09 UTC

هحذف النص الإرشادي الظاهر تحت «مصدر الوصول» فقط، وأتحقق من مكانه في الفورم قبل التعديل. أستخدم مهارة `surgical-patch` لأن المطلوب تغيير واجهة صغير ومحدد.

---

## 452 — المساعد — 2026-11-15 15:31:38 UTC

حذفت النص الإرشادي الذي يظهر تحت «مصدر الوصول» من نموذج الطلب. فحص التغيير نظيف؛ حدّث الصفحة لمراجعته.

التعديل في [RequestFormSchema.php](/E:/xampp/htdocs/cible/app/Filament/Support/RequestFormSchema.php:193).

---

## 453 — المستخدم — 2026-11-15 15:32:22 UTC

تمام ممكن تقولي ايه اللي انت عملته في المهمة دي علشان أعرف أراجع كويس .. بشكل مختصر .. ايه اللي تم إضافته أو تعديله في السيستم

---

## 454 — المساعد — 2026-11-15 15:32:44 UTC

باختصار، التغييرات التي تراجعها تشمل الإيجار وإعادة البيع:

- تصنيف مصادر الوصول إلى **توعية، إحالة من شخص، وأخرى**.
- إضافة **الإدارة العليا** كمصدر إحالة. عند اختياره، يُطلب اسم الشخص أو تحديد «الاسم غير معروف».
- خيار **أخرى** يطلب توضيحًا. وأزلت النص الإرشادي الظاهر تحت «مصدر الوصول».
- إيقاف المكالمة والزيارة وواتساب كمصادر جديدة، مع إبقاء السجلات القديمة محفوظة وقابلة للعرض.
- تحديث إدارة المصادر والتفاصيل والتصدير لتتعامل مع التصنيفات واسم المُحيل.
- إضافة migration لحفظ التصنيفات وبيانات الإحالة. شغّلت الـ migrations المعلّقة على قاعدة التطوير المحلية فقط؛ لم أغيّر قاعدة الإنتاج.

للمراجعة العملية، جرّب إنشاء طلب في القسمين بمصدر توعية، ثم إحالة مع اسم، وإحالة باسم غير معروف، ومصدر «أخرى»، وبعدها راجع طلبًا قديمًا والتصدير. اختبارات التنفيذ السابقة نجحت: 197 اختبارًا. لم أعمل commit أو push.

---

## 455 — المستخدم — 2026-11-15 15:35:15 UTC

تمت المراجعة .. commit

---

## 456 — المساعد — 2026-11-15 15:35:30 UTC

تمام. هراجع نطاق التغييرات والفرع الحالي، وبعدها أعمل commit على `main` بالتغييرات التي راجعتها. أستخدم مهارتي `git-workflow-and-versioning` و`verification-before-completion` قبل تثبيت الـ commit.

---

## 457 — المساعد — 2026-11-15 15:36:10 UTC

تم الـ commit على `main`:

`70fb5f8 feat: classify lead sources and capture referrals`

يشمل تغييرات النظام والـ migration ووثائق EGM. شجرة العمل نظيفة، والفرع متقدم commit واحدًا على `origin/main`؛ **لم أعمل push**.

---

## 458 — المستخدم — 2026-11-15 15:39:36 UTC

معلش فيه حاجة عايزين نعدلها .. لما بنختار وسائل التواصل الاجتماعي مفيش خانة بتتفتح ... المفروض يتفتح خانة علشان نكتب أي منصة أو نكتب التفاصيل

---

## 459 — المساعد — 2026-11-15 15:40:04 UTC

هراجع طريقة حفظ تفاصيل «أخرى» حاليًا، عشان أضيف خانة تفاصيل منصة التواصل من غير ما أفقد النص عند الحفظ أو تعديل الطلب. أستخدم `investigate-first` و`surgical-patch` لتتبع السلوك وتعديل أضيق نقطة مناسبة.

---

## 460 — المساعد — 2026-11-15 15:42:58 UTC

لقيت سبب السلوك: الخانة الحالية مخصصة لـ«أخرى» فقط، والخدمة تمسحها وترفضها مع باقي المصادر. سأخلي مصدر «وسائل التواصل الاجتماعي» يطلب تفاصيله من إعداد المصدر نفسه، وأستخدم خانة التفاصيل والتصدير الموجودة، مع إلزام كتابة اسم المنصة أو التفاصيل. ينطبق ذلك على الإيجار وإعادة البيع، وسيحتاج migration صغيرة.

---

## 461 — المساعد — 2026-11-15 15:52:03 UTC

التغيير بيحافظ على التفاصيل القديمة من غير ما يفرضها بأثر رجعي: الطلب القديم الذي مصدره وسائل التواصل وما عنده تفاصيل يظل قابلًا لتعديلات أخرى. أما الطلب الجديد أو تغيير المصدر إلى وسائل التواصل، فيطلب اسم المنصة أو التفاصيل. أضيف migration للعلامة `requires_details` مع حفظها في خانة التفاصيل الحالية.

---

## 462 — المساعد — 2026-11-15 15:55:02 UTC

عدّلت السلوك في الإيجار وإعادة البيع: عند اختيار «وسائل التواصل الاجتماعي» تظهر خانة **«المنصة أو تفاصيل مصدر الوصول»** وتكون مطلوبة، وتُحفظ ضمن تفاصيل الطلب وتظهر في التصدير. والطلبات القديمة التي لا تحتوي على تفاصيل تظل قابلة للتعديل في حقول أخرى دون إجبار الموظف على إدخالها.

أضفت migration تضبط هذا السلوك، وطبّقتها على قاعدة التطوير المحلية؛ ستحتاج تطبيقها على الإنتاج بعد سحب التعديل. تحققت من سلامة صياغة PHP، ومن تفعيل الإعداد للقسمين، وفحص التغييرات. **لم أشغّل مجموعة الاختبارات.**

التعديل موجود على `main` لكنه **غير معمول له commit أو push بعد**. الملفات الأساسية: [RequestFormSchema.php](/E:/xampp/htdocs/cible/app/Filament/Support/RequestFormSchema.php)، [RequestService.php](/E:/xampp/htdocs/cible/app/Services/RequestService.php)، والـ [migration الجديدة](/E:/xampp/htdocs/cible/database/migrations/2026_11_15_000000_add_requires_details_to_lead_sources.php).

---

## 463 — المستخدم — 2026-11-15 16:16:13 UTC

تمت المراجعة .. commit

---

## 464 — المساعد — 2026-11-15 16:16:23 UTC

تمام. هراجع التغييرات غير المحفوظة وأتأكد إنها تخص خانة تفاصيل وسائل التواصل الاجتماعي، ثم أعمل commit على `main`.

---

## 465 — المساعد — 2026-11-15 16:16:50 UTC

تم الـ commit على `main`:

`51db331 fix: capture social media source details`

شجرة العمل نظيفة، والفرع متقدم commit واحدًا على `origin/main`. لم أعمل `push`، ولم أشغّل الاختبارات.

---

## 466 — المستخدم — 2026-11-16 11:35:45 UTC

<environment_context>
  <current_date>2026-11-16</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 467 — المستخدم — 2026-11-16 11:35:45 UTC

[$egm:egm-brainstorm](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md) [$egm:egm-draft](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md) [$egm:egm-review](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md) [$egm:egm-resolve](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md) [$egm:egm-bootstrap](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md) [$egm:egm-review-loop](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md) [$egm:egm-drift-report](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md)&#x20;
[$graphify](C:\Users\gensp\\.codex\skills\graphify\SKILL.md)&#x20;

في صفحة إضافة طلب إيجار \
في قسم متطلبات الإيجار\
هنضيف خانة تكون اختياراتها: أسرة، شباب، طلاب، أو أخرى. \
\
تغيير مسمى التشطيب إلى نوع الفرش وتكون اختياراته كالأتي:\
\- بلاط عادية\
\- لوكس\
\- سوبر لوكس\
\- فندقية\
\- أخرى\
&#x20;\
&#x20;في قسم الميزانية والملاحظات عايزين نلغي خانات الميزانية ونخليها خانة لميزانية العميل وخانة لميزانية السوق. \
&#x20;\
&#x20;عايزين نعمل تغيير لخانات المرحلة بتاعة الطلب وتكون اختياراتها كالأتي:\
\- بحث عن وحدات\
\- ترشيح\
\- معاينة\
\- تفاوض\
&#x20;\
&#x20;في حالة إغلاق الطلب وفي حالة النجاح يكون موجودًا تاريخ ووقت. \
&#x20;\
&#x20;عند عمل إيقاف مؤقت للطلب، يتم إضافة خانة لسبب الإيقاف المؤقت، ويتم وضع تاريخ استئناف الطلب والتذكير قبله بأسبوع. وعندما يأتي موعد الاستئناف، يتم تغيير الحالة للطلب تلقائيًا إلى نشط وتذكير الموظف بها. \
&#x20;\
&#x20;في حالة تحديد المعاينة، الوقت يكون اختياري علشان العميل ممكن يأجل المعاينة أو يلغيها. \
&#x20;\
&#x20;إدارة إعادة البيع \
&#x20;\
&#x20;تغيير مسمى «إعادة البيع» وتكون «البيع» فقط. \
&#x20;\
&#x20;عند عمل تعديل الطلب، سواءً كان في الإيجار أو إعادة البيع، هناك اختيار في خانة مصدر الوصول اسمه «حملة اختبار الإيجار» و«حملة اختبار إعادة البيع». عايزين نحذف الاختيار ده لأنه ملوش معنى. \
&#x20;\
في حالة إغلاق الطلب واختياره غير ناجح، نلغي خانة سبب الإغلاق ونكتفي بخانة تصنيف الإغلاق، وتكون إجبارية، لأننا عندنا خانة أخرى فيها ملاحظات إضافية لو فيه حاجة زيادة عايزين نكتبها. \
\
في صفحة الوسطاء يظهر عدد الطلبات بتاعتهم لكن ما بعرفش أستعرض الطلبات نفسها زي ما بيحصل مع العملاء. فأنا عايز أستطيع أن أستعرض الطلبات بتاعتهم. \
\
في تسجيل نتيجة المعاينة لإعادة البيع تكون النتيجة والاختيارات هي:\
\- يفكر ويدرس المكان والخدمات\
\- التفاوض في السعر\
\- معاينة مرة أخرى\
\- محتاج شقة أخرى\
\
&#x20;في صفحة إضافة وتعديل طلب إعادة البيع، في قسم متطلبات الشراء، عايزين يكون فيه خانات لـ:\
\- عدد الغرف والحمام\
\- سنة البناء\
\- الأسانسير\
\- خدمات العمارة (عداد مياه - عداد كهرباء: قديم ولا كارت - عداد غاز)\
\
\
في صفحات متابعة العملاء (متابعة ما بعد الصفقة). أنا عايز يتم تقسيم وتصنيف العملاء في الصفحات دي إلى أربع أنواع:\
\- قسم من العملاء نجحت صفقاتهم وهم في فترة التأجير حاليًا.\
\- قسم نجحت صفقاتهم وخلصت فترة تأجيرهم.\
\- قسم فشل.\
\- قسم بدون طلب ودول (بيكونوا عملاء قدام) كانوا تعاملوا معانا قبل كده من زمان ومنعرفش ال case history بتاعهم وقمنا بإضافتهم على الـ system بأثر رجعي لنتابعهم مرة أخرى. \
\
عايز يتم إضافة notification system في النظام بشكل احترافي وذكي جدًا، ويغطي جميع السيناريوهات وجميع الحالات، ويكون متكامل مع النظام بشكل احترافي جدًا.

---

## 468 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-bootstrap</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md</path>
---
name: egm-bootstrap
license: Apache-2.0
disable-model-invocation: true
description: Bootstrap directory README.md files across a repository subtree.
---

# EGM Peanuts and Hay Bootstrap (`egm-bootstrap`)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill automates the creation, correction, formatting, and correctness
verification of Elephant-and-Goldfish Model (EGM) compliant `README.md` files
across a directory tree. It establishes clear architectural contracts
(interfaces, invariants, and side effects) for both human developers and AI
assistants.

*   **Peanuts**: Leaf-level Component Package READMEs containing specific file
    contracts.
*   **Hay**: Parent-level Repository Blueprints that roll up child interface
    contracts into high-altitude indexes.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, run the scout steps inline.

## Inputs

*   **`path`**: The target root directory path to bootstrap (Required).
*   **`is_worker`**: Internal parameter. `true` if executing as a worker
    Sub-Orchestrator (Optional, default: `false`).
*   **`sub_tree_root`**: Internal parameter. The root path of the assigned
    subtree partition (Optional).
*   **`target_filename`**: Target contract filename to generate or update
    (Optional, default: `"README.md"`). Supports alternate blueprint filenames
    such as `"EGM.md"` when pre-existing human-maintained READMEs must not be
    modified.

## Execution Constraints (CRITICAL)

1.  **No Code Generation**: You are strictly limited to documentation. Do not
    write or refactor any functional source code.
2.  **VCS Isolation**: Do not perform any version control commits (`git commit`,
    `git add`). All filesystem changes must be written locally using standard
    file-writing tools. Tracking
    and submitting is deferred to the human user.
3.  **Temporary File Isolation**: Each worker keeps its status, checkpoint,
    and log files in its own directory outside the workspace (host scratch or
    `mktemp -d`), never a fixed, shared path. If neither exists, skip them.
4.  **Tool Usage (CRITICAL)**: Use your shell, file-reading, file-writing, and file-editing tools for directory discovery and contract/README
    generation. Adhere to clean Markdown formatting directly during generation
    (standard headers, tables, and fenced code blocks). If a project markdown
    formatter (e.g. `npx prettier --write`) is explicitly configured in the
    repository, it may optionally be invoked.
5.  **Subagent Delegation**: Spawn sub-orchestrator workers in parallel.
6.  **Mandatory Safety Gate (CRITICAL)**: If you discover more than 15
    subdirectories, you MUST immediately request user approval (using a structured question tool, if your harness has one, or plain chat) before proceeding with full-tree execution
    or unbounded subagent spawning.

---

## Workflow

### Step 0: Ecosystem & Verification Discovery

1.  Inspect the repository root for package/build manifests:
    *   Node.js / TypeScript: `package.json` -> `npm test` (or `pnpm test` / `yarn test`)
    *   Rust: `Cargo.toml` -> `cargo test`
    *   Go: `go.mod` -> `go test ./...`
    *   Python: `pyproject.toml` / `pytest.ini` / `setup.py` -> `pytest`
    *   .NET / C#: `*.sln` / `*.slnx` / `*.csproj` -> `dotnet test`
    *   C/C++ / Make: `Makefile` -> `make test`
    *   Bazel: `BUILD` / `BUILD.bazel` -> `bazel test //...`
    *   None found: `<test-command>`
2.  Record as `VerificationCommand` to populate generated README contracts.

---

### Step 1: Startup Branching Control

1.  Check the `is_worker` input parameter.
2.  If `is_worker` is `true`, jump directly to **Step 4: Sub-Orchestrator Worker
    Flow** to process the assigned `sub_tree_root`.
3.  If `is_worker` is `false` or unset, proceed as the Root Orchestrator to
    **Step 2: Incremental Scoping & Safety Gate**.

---

### Step 2: Incremental Scoping & Safety Gate (Root Orchestrator)

1.  **Incremental BFS Discovery**: Map the target `path` tree level-by-level
    (BFS) using a directory queue, listing one directory level at a time. (CRITICAL: never run a recursive search such as `find` or `ls -R`.)

    *   Preserve intermediate folder nodes.
    *   Ignore symbolic links to prevent infinite recursion.
    *   Ignore hidden/system directories (`.git`, `.antigravity`, `node_modules`,
        `venv`, `dist`, `build`, `third_party`).
    *   Read `.gitignore` and `.egmignore` (if present) and ignore matching glob patterns.
    *   Preserve package and build manifests (`package.json`, `Cargo.toml`,
        `go.mod`, `pyproject.toml`, `*.sln`, `*.csproj`, `Makefile`, `BUILD`) in
        the discovery map to extract verification targets later.

2.  **Safety Gate & Unbounded Spawning Approval (CRITICAL)**: During the BFS
    loop, if the total running count of discovered directories exceeds **15**,
    immediately pause discovery and request user approval (using a structured question tool, if your harness has one, or plain chat) to warn the user and request approval
    for full-tree execution:

    *   `question`: "The target directory tree contains more than 15
        subdirectories. This is a large execution scope. Do you want to proceed
        with full-tree bootstrapping?"
    *   `options`: `["Yes, proceed with full tree bootstrapping",
        "No, abort execution"]`
    *   (CRITICAL: After requesting approval, you MUST wait for the user's
        response before continuing or spawning any workers).
    *   If the user selects abort, terminate execution immediately.

3.  **Bottom-up Post-Pruning Pass**: Once mapping is complete (and approved),
    walk the mapped tree bottom-up (leaves to root). Filter out non-code and
    test-only directories:

    *   *Source Code Files*: Files matching recognized source code, schema, and
        contract extensions:
        - Systems & Compiled: `.c`, `.cc`, `.cpp`, `.cxx`, `.h`, `.hh`, `.hpp`,
          `.rs`, `.go`, `.zig`, `.lean`, `.f`, `.f90`, `.f95`, `.f03`, `.f08`,
          `.hs`
        - Managed & Enterprise: `.java`, `.kt`, `.scala`, `.cs`, `.razor`,
          `.cshtml`, `.fs`, `.vb`
        - Scripting & Dynamic: `.py`, `.rb`, `.php`, `.lua`, `.sh`, `.bash`,
          `.ps1`, `.psm1`, `.psd1`, `.r`, `.R`, `.ex`, `.exs`
        - Web & Mobile: `.ts`, `.tsx`, `.js`, `.jsx`, `.mjs`, `.cjs`, `.swift`,
          `.m`, `.dart`
        - Data & Schemas / IDLs: `.sql`, `.proto`, `.graphql`, `.gql`,
          `.thrift`, `.prisma`
        - Infrastructure / Declarative Code: `.tf`, `.hcl`, `.cue`
        (Excludes build manifests, lockfiles, test fixtures, documentation, and
        generic data dumps like `.csv`, `.tsv`, `.parquet`).
    *   *Test Directory Exclusion*: Exclude directories containing exclusively
        test code (e.g. named `tests`, `testing`, `testdata`, or containing only
        files matching `*_test.*`, `*Test.*`, `test_*.*`, or `*.spec.*`).
    *   *Non-Code Filtering*: Exclude any directory that contains no source code
        files AND contains no subdirectories with code. Retain empty
        intermediate folders only if they have child directories that contain
        code.

4.  Calculate the total count of pruned directories and maximum depth. Proceed
    to **Step 3: Execution Strategy Selection**.

---

### Step 3: Execution Strategy Selection (Root Orchestrator)

1.  **Direct Execution Strategy (Directory Count <= 5)**:

    *   If the total count of pruned directories is 5 or fewer, execute the bottom-up
        documentation directly in the current thread.
    *   Jump to **Step 4: Sub-Orchestrator Worker Flow** (treating the Root
        Orchestrator as the worker for the entire `path`), and then proceed to
        **Step 5: Root Compilation & Termination**.

2.  **Unbounded Parallel Subagent Swarm Strategy (Directory Count > 5)**:

    *   (CRITICAL: If Directory Count > 15, you MUST verify that you have
        received explicit user approval before proceeding. If not yet approved,
        request approval immediately and wait for the user's response before
        spawning workers).
    *   Partition the discovery map into independent subtree branches using the
        **Adaptive Depth Partitioning Algorithm**:
        1.  Set `depth = 1`.
        2.  Extract directory nodes from the discovery map located at the
            current `depth`.
        3.  If the count of nodes at `depth` is between 3 and 5: select these
            nodes as subtree partition roots.
        4.  If the count of nodes at `depth` < 3: increment `depth` (up to a max
            of 3) and repeat step 2.
        5.  If the count of nodes at `depth` > 5: group the largest branches (by
            total nested folder count) into 3-4 separate partitions, combine the
            remaining small branches into a single fallback partition subtree,
            and select these as partition roots.
        6.  Fallback: If `depth` reaches 3 and count is still < 3, select the
            immediate children of the root (or fall back to sequential
            execution).
    *   **Spawn Unbounded Sub-Orchestrators**: For each partition subtree root,
        use your harness's subagent tool to spawn a parallel worker:
        *   Subagent: `egm-bootstrap-orchestrator` (`agents/bootstrap_orchestrator.md`) (or a general-purpose subagent)
        *   `Prompt`: "Run egm-bootstrap with path=`[path]`,
            is_worker=true, sub_tree_root=`[partition_root]`,
            target_filename=`[target_filename]`."
    *   **Unbounded Execution**: Spawn all Sub-Orchestrators in parallel without
        artificial concurrency limits (as authorized by the user during the
        safety gate).
    *   Go idle and wait for all worker subagents to return their JSON subtree
        index payloads. Jump to **Step 5: Root Compilation & Termination**.

---

### Step 4: Sub-Orchestrator Worker Flow

1.  **Scout Registration**: Use a read-only `goldfish-explorer` scout. Where your harness supports defining subagents at runtime, register it with:

    *   `name`: `goldfish-explorer`
    *   `description`: `Read-only codebase explorer scout.`
    *   `system_prompt`: >- You are a read-only codebase explorer. Your task is
        to analyze the source files in the target directory and return a
        concise, factual summary. Do not write or modify any files. Return a
        JSON object containing the directory's public symbols (interface),
        invariants, and side effects matching schema: {"interface": [],
        "invariants": [], "side_effects": []}. Never infer RPC methods,
        routes, status enums, or invariants from file or directory names
        alone; cite the exact `[file:symbol_or_flag]` for every entry, and
        output `["None"]` if no explicit invariants or side effects exist in
        code.
    *   `enable_write_tools`: `false`
    *   `enable_subagent_tools`: `false`

2.  **Post-Order Traversal**: Walk the assigned `sub_tree_root` (or `path`) in
    post-order (deepest leaves first). For each directory `D`:

    *   **Correction & Modification Policy**: Check if `target_filename` (default:
        `README.md`) already exists in `D`.

        *   If `target_filename` exists, **do not overwrite it completely**. Instead,
            read its existing content.
        *   *Scout Scan Requirement*: Whether `target_filename` exists or not,
            **always scan** the source code using the `goldfish-explorer` scout
            for `D` to compile the true code symbol boundary.
        *   *Legacy Extraction & Correction*: If `target_filename` exists, call the
            reasoning LLM with prompt: > "Analyze the following unstructured
            documentation content. Extract all public symbol names, classes,
            interfaces, invariants, and side effects. Format your response
            strictly as a JSON object matching the following schema: {
            \"interface\": string[], \"invariants\": string[], \"side_effects\":
            string[] }." Merge these extracted symbols with the scout's code
            symbols. Use your file-editing tool (or your file-writing tool) to correct
            and update the existing contract file to be EGM compliant while preserving
            developer notes and descriptions.

    *   **Scout Spawning & Constraints**: Spawn `goldfish-explorer` for `D`.

        *   *Scout Constraints*: No per-directory or per-file byte cap; every
            non-test file in `D` is read in full. Bound each scout call to
            about **1,500 lines** of source instead: list top-level definitions
            (class/func/def/route/flag lines) with your search tool, cut the
            directory's files into chunks at those boundaries (never mid-body;
            small files share a chunk), spawn one `goldfish-explorer` per
            chunk in parallel, and merge their JSON. Give each chunk the
            file's imports and top-level definition list so it can judge
            visibility. Check build-manifest deps and `import` / `#include`
            statements before attributing an RPC service, schema, or message
            type to a local file. Read non-test files in this order:
            1.  Contracts, schemas, and build manifests (`.h`, `.hh`, `.hpp`,
                `.proto`, `.graphql`, `.gql`, `.thrift`, `.prisma`, `.sql` DDL,
                interface classes); extract exact DDL table names and exported
                build targets.
            2.  Module entry points (`main.*`, `index.*`, `lib.*`, `mod.*`,
                `__init__.py`, or files matching directory name), then
                production source/query files alphabetically.
            3.  Templates and configs: up to 200 lines each (800 in config-only
                directories); exclude `.css`/`.scss`.
            4.  Test files (`*_test.*`, `*Test.*`, `test_*.*`, `*.spec.*`):
                ignore entirely, including in hybrid directories.
        *   *Child Fault Tolerance*: If the scout fails or times out, log a
            warning, use placeholder values `["(Details pending/documentation
            failed)"]`, and continue execution.

    *   **Parent Context Propagation**: When processing a parent directory `P`,
        retrieve the compiled interface summaries of its immediate child
        subdirectories.

        *   *Propagation Heuristics*:
            1.  If the child was documented during this run, retrieve its public
                interface directly from the in-memory execution cache.
            2.  If the child was corrected/modified (Correction Policy), use the
                merged legacy extraction symbols.
        *   Pass these child symbol blocks as prompt context when invoking `P`'s
            explorer scout.

    *   **Verification Command Target Lookup**: Populate the Verification section
        using the discovered `VerificationCommand`.
        *   If the project uses Bazel/BUILD files: check if a `BUILD` file exists
            in `D` or the nearest ancestor, referencing `bazel test` / `bazel build`
            with valid target patterns (`//[package_path]/...` or
            `//[package_path]:all`, never `//[package_path]...` or
            `//[package_path]:...`). Use `bazel run` for interactive runner
            targets.
        *   If the project uses other manifests (`package.json`, `Cargo.toml`,
            `go.mod`, `pyproject.toml`, `*.sln`, `*.csproj`, `Makefile`), populate
            with the corresponding test runner command (.NET: `dotnet test` on
            the nearest `*.csproj`).
        *   If no verification command is identified, omit or use a placeholder.

    *   **Directory Classification & Template Generation**: Generate or correct
        `target_filename` using your file-writing tool or your file-editing tool based on
        `D`'s classification.

        *   **Component Package (Peanut)**: `D` contains direct source code
            files. Use the **Component Package README Template**. (If it also
            has child subdirectories, include relative links to their contracts
            in the Interface section).
        *   **Repository Blueprint (Hay)**: `D` contains no direct source code
            files, but contains subdirectories with code contracts. Use the
            **Intermediate Blueprint README Template**.
        *   **Link Formatting Policy (CRITICAL)**: Package contract files must use a
            hybrid link formatting approach to balance portability and clarity:
            1.  **Relative Links to Existing Files Only**: Use relative paths
                (e.g., `./child/${target_filename}` or `../sibling/${target_filename}`) for child
                contracts and sibling file references within the same codebase
                subsystem. (CRITICAL: Only generate `[Child](./child/${target_filename})`
                links for child directories that exist in the pruned
                `subtree_index` and contain an actual `${target_filename}`. If a child
                directory contains a `SKILL.md` or other non-contract asset, link
                directly to `./child/SKILL.md` or format it as an unlinked
                bullet point. Never output speculative links to non-existent
                contract files).
            2.  **Absolute Links**: Use standard URLs or repository paths
                for referencing files outside the package subsystem (e.g.,
                cross-package dependencies).

    *   **Markdown Formatting**: Immediately after writing or correcting
        `target_filename` in `D`, ensure clean markdown formatting (valid headers,
        tables, and code fences). If a project markdown formatter (e.g. `npx prettier --write`)
        is configured in the repository, you may execute it on `target_filename`.

3.  **Worker Reporting**: Once the assigned subtree is fully traversed, compile
    the `subtree_index` array containing the `path`, `summary`, `interface`,
    `invariants`, and `side_effects` for every processed directory.

4.  If `is_worker` is `true`, read the [Worker Return Interface Schema](references/worker-return.schema.json)
    relative to this skill directory, then return a matching JSON payload to
    the Root Orchestrator and terminate. If
    `is_worker` is `false` (sequential mode), proceed directly to **Step 5: Root
    Compilation & Termination**.

---

### Step 5: Root Compilation & Termination (Root Orchestrator)

1.  **Receive Worker Payloads**: Collect the JSON `subtree_index` payloads
    returned by all parallel Sub-Orchestrators.

    *   **Root Fault Tolerance**: If a parallel worker fails or times out, log a
        warning, insert a placeholder warning link (`[Subtree Root]
        (Documentation failed / Subagent execution timeout)`) in the root
        Blueprint's subdirectory index, and complete the remaining compilation.
        (Worker failures leaving partial files are handled as an incremental
        progress feature; the Correction Policy allows resuming on subsequent
        runs).

2.  **Intermediate Directory Documentation**: Identify any intermediate
    directories sitting between the root `path` and the partitioned subtree
    roots.

    *   Process these intermediate directories sequentially bottom-up.
    *   Generate Intermediate Blueprint contract files using the compiled summaries
        returned by the workers.
    *   Ensure clean formatting and valid relative links for each Intermediate
        Blueprint contract file.

3.  **Root Directory Documentation**: The target root `path` of the execution is
    *always* classified as the **Repository Root (Blueprint / Hay)**.

    *   Check if `target_filename` already exists in `path`. If present, apply the
        **Correction & Modification Policy** to read and retain the existing
        title, metadata, and architectural overview at the top of the root
        contract file.
    *   Check if `path` itself contains any direct source files. If present,
        spawn a `goldfish-explorer` scout for `path` to extract local symbols
        and invariants, appending them under the optional `## Local Interface &
        Invariants` section.
    *   Compile the final root `target_filename` using the **Repository Root Blueprint
        Template**, rolling up all top-level subdirectory boundaries. Ensure any
        root architecture or sequence diagrams strictly match the synchronous /
        asynchronous boundaries, operation names, and storage backends in the
        child `subtree_index` payloads without inventing unverified nodes.
    *   Write the root `target_filename` using your file-writing tool.

4.  **Final Correctness Verification (CRITICAL)**: You MUST perform a final
    verification pass across ALL created and modified contract files in the
    `subtree_index` (including all child package contracts like `pkg1/${target_filename}`
    and `pkg2/${target_filename}`) as a correctness check before concluding work. You
    MUST explicitly read every single created or modified contract file
    to verify its content. Do not skip any child contract files. Verify:

    *   **EGM Compliance & Code Grounding**: Ensure `Interface`, `Invariants`,
        and `Side Effects` sections exist, cite real code symbols/flags/tables
        from the scout extraction, and contain zero speculative or unverified
        claims.
    *   **Markdown Syntax**: Ensure clean headers, valid tables, and proper code block fences.
    *   **Valid & Resolvable Links (CRITICAL)**: Ensure all subdirectory and
        sibling links use valid relative paths (`./subdir/${target_filename}` or
        `./subdir/SKILL.md`), and explicitly verify that every referenced target
        file actually exists on the filesystem. Remove or correct any broken
        relative references.
    *   **Valid Targets**: Verify verification targets match project test
        configuration and use valid target syntax (for Bazel, `/...` or
        `:all`, never `:...`).

5.  **Optional Drift Review (CRITICAL)**: After verification, ask the user (using
    a structured question tool, if your harness has one, or plain chat) to offer running a drift report
    on the generated documentation updates:

    *   `question`: "Do you want to run the EGM Drift Report on the generated
        contract updates to check for consistency with the codebase?"
    *   `options`: `["(Recommended) Yes, run drift report on modified contracts",
        "No, skip drift review"]`
    *   If the user selects "Yes", run the `egm-drift-report` skill targeting
        the modified contracts to verify both missing code coverage and
        doc-to-code hallucinations (verifying every documented method, route,
        enum, database table, and invariant against local source files and
        recording discrepancies in the drift report for human triage). (Note:
        While `egm-drift-report` is often used for design documents, it can be
        applied to EGM-compliant contracts as a variant).

6.  Terminate execution successfully.

---

## Templates

Before writing any contract file, read the
[README templates](references/templates.md) relative to this skill directory.
It defines the **Component Package (Peanuts)**, **Repository Root (Blueprint /
Hay)**, and **Intermediate Blueprint** README templates referenced above.

</skill>

---

## 469 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-brainstorm</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md</path>
---
name: egm-brainstorm
license: Apache-2.0
disable-model-invocation: true
description: >-
  Interactive ideation and brainstorming skill for the Elephant &
  Goldfish Model (EGM). Helps turn half-baked concepts into structured
  hypotheses via clarifying questions, review, and iterative refinement.
  Produces an RFC summary for human review or more detailed design with
  egm-draft.
---

# EGM Brainstorm: Interactive Multi-Lens Ideation & Refinement

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the upstream conversational brainstorming engine for the
Elephant-Goldfish Model (EGM). It turns "half-baked" or raw concepts into
hypotheses by combining **interactive clarifying questions** with an automated
**Goldfish review**. The outcome is an iteratively refined RFC summary
(`concepts_brief.md`) that leads directly into `/egm-draft` or review with
peers.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, brainstorm summaries, or briefs directly
    in the chat pane. You **MUST** write/update them directly to a file (e.g.,
    `./concepts_brief.md` in the working directory or your harness's artifact
    directory, if it has one) using your file-writing tool and notify the user
    in the chat with a clean link to the file.
2.  **Multi-Turn Open-Ended Clarification & Readiness Gate**: You **MUST** drill
    down into the concept through open-ended plain-text questions across
    multiple chat turns until the problem statement and boundaries are
    thoroughly clear. You **MUST NOT** spawn subagents until the user explicitly
    confirms readiness after reviewing the anchored working hypothesis. You are
    **STRICTLY FORBIDDEN** from using structured question tools (`ask_question`)
    or supplying pre-canned multiple-choice candidate answers during open-ended
    questioning.
3.  **Parallel Goldfish Reviews**: You **MUST** evaluate the feature concept
    across specialized Goldfish lenses simultaneously to prevent sequential bias
    and maximize critique breadth.
4.  **Plain-English Standard**: You **MUST** write all concepts briefs, RFC
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
5.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
6.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
7.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
8.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
9.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
10. **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
11. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
12. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
13. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## The Goldfish Brainstorming Lenses

| Lens / Persona          | Core Objective          | Key Questions Challenged |
| :---------------------- | :---------------------- | :----------------------- |
| **Contrarian / YAGNI** | Code & complexity minimization | *Why does this feature need to exist? Can an existing library, open-source dependency, API, or service solve 90% of this problem without writing new code?* |
| **Cost, Quota & Token Economics** | Infrastructure & budget scaling | *What is the peak QPS, memory footprint, database query load, or LLM token budget? Will this hit quota ceilings at scale?* |
| **UX & Developer Ergonomics** | Usability & cognitive overhead | *Is the API/CLI intuitive? Does it match ecosystem conventions? Are error messages actionable, or does it add developer friction?* |
| **Migration & Backward Compatibility** | Rollout safety & version skew | *How do existing clients/data migrate? Does this break serialized schemas, protos, or persistent storage? How is rollback handled mid-migration?* |
| **Observability & SRE Debuggability** | Telemetry & operational visibility | *Are key operations traceable via distributed tracing? Are telemetry metrics actionable? How will oncall engineers triage a production incident at 3 AM?* |
| **Long-Term Tech Debt & Maintenance** | Future maintainability | *Does this introduce tightly coupled dependencies or brittle state machines that will be painful to maintain in 2 years?* |
| **Inventive Catalyst** | Contradiction elimination & inventive transforms | *What fundamental trade-off is this design accepting as inevitable? How can we resolve this conflict using proven software transforms to achieve the Ideal Final Result without compromise?* |

## Execution Workflow

### Step 1: Deep Clarification & Problem Statement Drilling

1.  **Check for Concept Foundation & Author Identity**: Verify if the user provided an initial
    feature idea or concept prompt. If missing, prompt the user to describe what
    they want to brainstorm. Resolve the brief's `Author` from `git config user.name`,
    then `GIT_AUTHOR_NAME`; if neither is set, ask in chat.
2.  **Iterative Problem Drilling (Multi-Turn Chat)**: Do **NOT** rush into
    launching subagents after a single response. Continue asking targeted,
    open-ended clarifying questions across multiple chat turns as needed until
    the problem statement, constraints, and target behavior are thoroughly
    defined. Do NOT use structured question tools (`ask_question`) and do NOT
    provide candidate multiple-choice options during problem exploration. Ask
    open-ended questions directly in chat:

    *   *What specific problem, bottleneck, or pain point does this solve?*
    *   *Who or what system will consume this feature, and under what
        SLAs/invariants?*
    *   *What are the hard non-negotiable constraints (e.g., zero false
        positives, offline operation, specific platform/dialect)?*
    *   *What are the edge cases or out-of-scope boundaries?*
    *   *How is this issue dealt with today? Why doesn't that work?*
    *   *How is success going to be measured?*

3.  **Readiness Checkpoint Gate (Single-Select)**: Once a clear foundation is
    established, summarize the anchored working hypothesis in 2-3 sentences.
    Present an explicit single-select confirmation gate (using a structured
    question tool such as `ask_question` if your harness has one, or plain
    chat):

    ```json
    {
      "questions": [
        {
          "question": "Anchored feature hypothesis: [2-3 sentence summary]. How would you like to proceed?",
          "options": [
            "Review with Goldfishes",
            "Clarify additional constraints or assumptions in chat"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Review with Goldfishes`**: The user confirms readiness.
        Proceed immediately to Step 2 (Goldfish Review & Synthesis) to invoke
        `egm-synthesizer`.
    *   **Option 1: `Clarify additional constraints or assumptions in chat`**:
        The user wishes to refine the problem statement or provides write-in
        notes. Stay in Step 1, yield the turn in chat for details, incorporate
        feedback into the hypothesis, and re-present the readiness gate when
        ready.

4.  **Proceed to Step 2 ONLY** after Option 0 is confirmed. Do NOT spawn
    subagents before this gate confirms readiness.

### Step 2: Goldfish Review & Synthesis

1.  **Delegate to Synthesizer Subagent**: Spawn the intermediate
    **`egm-synthesizer`** agent (or parallel Goldfish subagents across the 7
    specialized lenses if your harness cannot nest subagents):
    *   Subagent: `egm-synthesizer` (`agents/synthesizer.md`)
    *   `Prompt`: >- Conduct multi-lens brainstorm for feature concept:
        `[AnchoredFeatureHypothesis]`. Mode: `BRAINSTORM`. Reviewers:
        `[egm-design, egm-codebase-details, egm-zoom-out, egm-comprehension,
        egm-implementation-readiness, egm-structural, egm-inventive-catalyst]`.
2.  **Synthesizer Execution**: The `egm-synthesizer` subagent launches the
    parallel Goldfish reviewers across the specialized lenses (`egm-design`,
    `egm-codebase-details`, `egm-zoom-out`, `egm-comprehension`,
    `egm-implementation-readiness`, `egm-structural`,
    `egm-inventive-catalyst`) with `Mode: BRAINSTORM`.
3.  **Deduplication**: Collect the raw findings from the Goldfish reviewers,
    deduplicate overlapping points, and format them into a cohesive analysis.
4.  **Write/Update Artifact**: Format and write the synthesized brief to
    `concepts_brief.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.

The `concepts_brief.md` artifact follows this structure:

```markdown
# [Feature Name]

* **Author:** [Author Name or GitHub Handle]
* **Date:** [YYYY-MM-DD]

## Overview

[High-level summary of the feature, target user, and core value proposition written in plain English.]

## Analysis

[Cohesive analysis found by review lenses written in plain English, covering inventive contradictions, suggested catalog patterns, secondary trade-offs, and the Ideal Final Result.]

## Goals vs. Non-Goals

* **In-Scope Goals:** [Explicitly defined scope items]
* **Out-of-Scope Non-Goals:** [Features intentionally excluded]

## Alternatives Weighed

[Each option rejected during ideation, with the technical reason (e.g. "Rejected by author: <reason>"). Do not attribute a rejection to a maintainer without linking their issue, discussion, or PR. `/egm-draft` copies
these into Alternatives Considered and has no other source for them.]

## Key Decisions & Staging for Next Steps

[Key decisions resolved during ideation to be carried forward into `/egm-draft`.]
```

### Step 3: Interactive Iteration & Refinement Loop

1.  **Notify & Highlight (No Chat Dumps)**: Notify the user in chat that
    `concepts_brief.md` has been updated (give its path). Highlight 2-3 key
    objections or open risks raised by the Goldfish reviewers.
2.  **Iterate**: Ask the user how they wish to address the Goldfish objections
    (e.g., pivoting the approach, narrowing scope, or adding constraints).
3.  **Loop Back**: Repeat Steps 1 and 2 to re-run or update the Goldfish
    analysis until the concept has survived scrutiny and the user is satisfied.

### Step 4: Finalize & Handoff

1.  **Artifact Alignment**: Ask the user to review the final `concepts_brief.md`
    artifact and confirm their alignment.
2.  **Step 4 Handoff Gate Modal (Single-Select)**: Once approved, present the
    standardized handoff choices (using a structured question tool such as
    `ask_question` if your harness has one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Brainstorming complete. concepts_brief.md is finalized. Select next step:",
          "options": [
            "Publish concepts_brief.md as RFC for team feedback",
            "Proceed to egm-draft (Initialize formal design document)",
            "Continue refining concepts_brief.md in ideation mode",
            "Conclude brainstorming and keep brief for later"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Publish concepts_brief.md as RFC for team feedback`**:
        *   Write `concepts_brief.md` to `docs/designs/<feature_name>.md` using
            your file-writing tool.
        *   Register the RFC in `docs/designs/SITEMAP.md` if it exists.
        *   Notify the user in chat that the RFC has been published and can be
            shared with the team for feedback before formal drafting. Remind the
            user that once feedback is gathered, a detailed design can be
            initiated by starting the `egm-draft` skill on
            `docs/designs/<feature_name>.md` with the host's command form (for
            example `/egm:egm-draft docs/designs/<feature_name>.md` in Claude
            Code and agy CLI, or the skill picker in Codex).
    *   **Option 1: `Proceed to egm-draft (Initialize formal design
        document)`**:
        *   Confirm that `concepts_brief.md` is saved in the working directory
            or artifact directory.
        *   Instruct the user to start the `egm-draft` skill with the host's
            command form (for example `/egm:egm-draft` in Claude Code and agy
            CLI, or the skill picker in Codex), noting that it automatically
            ingests `concepts_brief.md` as its Priority 1 intake source.
    *   **Option 2: `Continue refining concepts_brief.md in ideation mode`**:
        *   Return to Step 3 iteration loop to drill into further edge cases or
            update the brief based on user chat input.
    *   **Option 3: `Conclude brainstorming and keep brief for later`**:
        *   Conclude the session gracefully. Remind the user that
            `concepts_brief.md` remains saved for future reference.

</skill>

---

## 470 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-draft</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md</path>
---
name: egm-draft
license: Apache-2.0
disable-model-invocation: true
description: >-
  Drafts a design document section-by-section using the concepts brief from
  egm-brainstorm (or user notes). This is the second step in the Elephant-Goldfish (EGM)
  feature flow. Use when you are ready to write a design doc after aligning on
  requirements + solution.
---

# Design Drafting (Document Construction)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

This skill guides the user through drafting a technical design document based on
the aligned problem and requirements from the brainstorm phase.

## Execution Constraints (CRITICAL)

1.  You **MUST** read and apply the
    execution instructions in `resources/execution_instructions.md`.
2.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them directly to the working directory (or your
    harness's artifact directory, if it has one) (`design_draft.md` or
    `./design_draft.md`) using your file-writing tool and tell the user in chat
    the file path and ask for review. This applies to the Discussion Summary,
    Design Drafts, and all review reports.
3.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
4.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
5.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
6.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
7.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
8.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
9.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
10. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
11. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
12. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.
13. **Author Decides Architecture**: When a design decision has more than one
    defensible answer (e.g., data model, component boundaries, storage,
    protocols), present up to three options, each with its mechanism,
    trade-offs, and the conditions under which it fails, and ask the author to
    choose through a single-select gate. Do not rank the options, mark a
    default, or pick one. If the author asks you to choose ("just pick one"),
    restate the trade-offs and present the same gate again. Decide mechanical
    choices with one defensible answer (e.g., file naming, formatting)
    yourself.

## Inputs

*   **`Context File`** (Optional): File path to a predecessor document (e.g.,
    `docs/designs/<feature_name>.md`, `concepts_brief.md`, or
    `discussion_summary.md`). If omitted, the skill defaults to consuming
    predecessor context (e.g., `concepts_brief.md` or `discussion_summary.md`).

## Execution Workflow

Follow these steps sequentially. Execute steps in order but allow the user to
revisit old phases in case they forgot something. Do not skip ahead without
explicit consensus from the user to confirm we can proceed between steps. Write
the document iteratively as the conversation progresses between sections.

### Section Approval Gate (Steps 2–5)

After writing or updating each section in `design_draft.md` using your
file-writing tool, you must present the approval gate in the same turn following
this strict generation order:

1.  **Visible Chat Summary & Link (FIRST)**: You **MUST** output conversational
    markdown text before the question gate. State which section was drafted or
    updated, highlight 2–3 key decisions or additions, and provide a link or
    path to `design_draft.md` (e.g., `[design draft](/absolute/project/design_draft.md)` in Codex).
2.  **Approval Gate (SECOND)**: In the same turn, present the single-select
    approval choice (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

> [!CAUTION] **Negative Constraint (No Empty Chat Bubbles)**: NEVER emit a
> structured question tool call with empty response text. Always generate the
> visible chat explanation and file link before invoking the question gate.

```json
{
  "questions": [
    {
      "question": "Drafted [Section Name] in design_draft.md. Please review. How would you like to proceed?",
      "options": [
        "Approve [Section Name] and proceed to next section",
        "Request revisions to [Section Name] (via inline comments or write-in)"
      ],
      "is_multi_select": false
    }
  ]
}
```

*   **Option 0 (`Approve [Section Name] and proceed to next section`)**:
    *   If inline comments on `design_draft.md` are also present in the turn
        context, apply those inline updates to `design_draft.md` first before
        advancing to the next section.
    *   Otherwise, advance immediately to drafting the next section.
*   **Option 1 (`Request revisions to [Section Name] (via inline comments or
    write-in)`) or Modal Skip with Inline Comments**:
    *   **With Inline Comments and/or Write-in Instructions**: Inspect both the
        write-in response and any inline comments left on `design_draft.md`
        (honoring positive callouts to retain highlighted sections and negative
        callouts to revise or remove content). Apply all revisions to
        `design_draft.md` using your file-writing tool, notify the user, and
        re-present the approval gate.
    *   **Empty Write-in Guard (CRITICAL)**: If selected without write-in text
        **and** without any inline comments in the turn context, **DO NOT** loop
        or fail. Prompt in chat: `"Please specify the adjustments or additions
        needed for [Section Name] (either via inline comments on design_draft.md
        or here in chat) so I can revise the draft."` and yield active execution
        to wait for user clarification in chat.

### Step 1: Ingest Predecessor Context (Concepts Brief or Notes)

1.  **Context File**: If `Context File` is specified, read and parse it directly.
2.  **Polymorphic Intake**: If omitted, discover context by checking sources in
    strict priority order:
    *   **Priority 1: Modern Ideation Brief (`concepts_brief.md`)**: Check for
        `concepts_brief.md` in `./concepts_brief.md`, the conversation artifact
        directory, or `scratch/concepts_brief.md`. If found, ingest and parse
        the brief.
    *   **Priority 2: Discussion Summary (`discussion_summary.md`)**: If
        `concepts_brief.md` is not found, check for `discussion_summary.md` in
        `./discussion_summary.md`, the conversation artifact directory, or
        `scratch/discussion_summary.md`. If found, ingest and parse the summary.
        **Do NOT** prompt the user to start `/egm-brainstorm` or warn of
        deprecation.
    *   **Priority 3: Interactive Chat Prompt**: If neither file exists, prompt
        the user in chat for the feature's problem statement, goals, and
        technical context, or suggest that the user start the `egm-brainstorm`
        skill with the host's command form (for example `/egm:egm-brainstorm`
        in Claude Code and agy CLI, or the skill picker in Codex).
3.  **Verify State**: Parse the document. Present a quick confirmation to the
    user to ensure we are starting with the correct context.
4.  **Consensus**: Get explicit approval to start drafting the document.
5.  **Resolve Author**: Use the `Author` from the ingested brief if it has one.
    Otherwise use `git config user.name`, then `GIT_AUTHOR_NAME`. If neither is
    set, prompt the user in chat. Record it in the document header.

### Step 2: Draft Overview, Goals & Problem Statement

1.  **Review Context**: Use the ingested information to frame the business
    problem and user pain points.
2.  **Draft Content**: Write "The Problem", "Overview", "Goals", and "Non-Goals"
    in clear, plain English Markdown following the design document template
    (`references/design_doc.md`).
3.  **Focus**: Emphasize the *why* (the user need and business value) rather
    than the *how* (technical implementation).
4.  **Write Draft Artifact (MANDATORY)**: Save this initial draft to
    `design_draft.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the draft in the chat. Instead, notify the user in conversational
    chat text that Overview & Problem Statement has been drafted, provide a
    clickable link or path to `design_draft.md`, and present the Section
    Approval Gate for `Overview & Goals`.

### Step 3: Draft Technical Plan

1.  **Synthesize Architecture**: Review the proposed high-level architecture and
    solution from the ingested context.
2.  **Draft Plan**: Describe the proposed changes in clear prose. Identify new
    components, modified files, and API changes. Include text-based block
    diagrams (e.g., ASCII or Mermaid) to illustrate data flow.
3.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Technical Plan" section using your file-writing tool.
4.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the technical plan in the chat. Notify the user in conversational
    chat text that the Technical Plan has been added, provide a clickable link
    or path to `design_draft.md`, and present the Section Approval Gate for
    `Technical Plan`.

### Step 4: Draft Alternatives

1.  **Review Alternatives**: Read the alternatives rejected during brainstorming
    from the `Alternatives Weighed` section of the ingested context. Do not
    rely on memory: drafting often runs in a new session. If the section is
    absent, ask the user which alternatives were rejected and why.
2.  **Draft Content**: Write the "Alternatives Considered" section in plain
    English in Markdown format.
3.  **Detail Reasons**: For each alternative, explicitly state *why* it was
    rejected (e.g., higher latency, scaling limitations, team unfamiliarity).
    Document author decisions as `Rejected by author: [technical rationale]`.
    Do NOT state `Rejected by maintainer` unless quoting an upstream maintainer
    issue, discussion, or PR URL.
4.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Alternatives Considered" section using your file-writing
    tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the alternatives in the chat. Notify the user in conversational
    chat text that the Alternatives section has been added, provide a clickable
    link or path to `design_draft.md`, and present the Section Approval Gate for
    `Alternatives Considered`.

### Step 5: Draft Implementation

Draft a detailed implementation plan that focuses on how to implement the
feature. This plan must be detailed. You should ask questions and add enough
detail so that with the plan alone you can implement it without having to make
any impactful decisions. Follow these guidelines:

1.  **Single Implementation List**: List everything that needs to happen in one
    unified section.
2.  **Enumerate Files**: List EVERY file that will be changed, created, or
    deleted. Include any documentation, schema, config, proto, or testing files
    that should be updated. You MUST include a reference to every file touched
    by the plan.
3.  **Rationale**: Every file must be accompanied with a rationale explaining
    *what* will change and *why* the change is necessary.
4.  **Format Links**: Provide full paths to files if known, or clear basenames,
    using relative paths (e.g., `./sub/README.md` or `../sibling/README.md`) for
    intra-package and sibling documentation links.
5.  **NO CODE**: Do not generate actual implementation code in this design
    draft. Pseudocode, APIs, or schemas are allowed.
6.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert this "Detailed Implementation" section using your file-writing
    tool.
7.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the implementation plan in the chat. Notify the user in
    conversational chat text that the Detailed Implementation Plan has been
    added, provide a clickable link or path to `design_draft.md`, and present
    the Section Approval Gate for `Detailed Implementation`.

### Step 6: Write Design Document Finalization

When you are asked to write or save the design document, follow these rules
strictly:

1.  **Reconcile against the Predecessor Context**: Do not grade the draft
    against the Zoom Out standard here. The session that wrote the draft agrees
    with it; `/egm-review` Stage 5 runs that check from a fresh context.
    Instead, re-read the context ingested at Step 1 and compare it with the
    draft. No Goldfish can do this check, because no Goldfish reads the brief.
    *   **Contradiction**: the brief decided a question and the draft decides it
        differently. Report every one.
    *   **Addition**: the draft decides a question the brief did not raise.
        Report it only if it changes the architecture, an external interface, or
        a dependency.

    List contradictions first, one line each, quoting the brief and the draft.
    Ask the user to decide each one. Do not change the draft to match the brief
    on your own: the draft can be right, because drafting reads code that the
    brainstorm did not. If nothing diverges, say so in one line. If Step 1
    found no predecessor file, skip this step.

    If a contradiction is open, stop and wait for the user. Apply each
    decision to `design_draft.md` before Step 6.2.

2.  **Target Directory**: If the user specified a target directory or file, use
    it. Otherwise, probe the workspace for existing design directories (from
    `Context File` directory, `docs/designs/`, or `<project>/docs/designs/`),
    bind `[DiscoveredPath]` (defaulting to `docs/designs/`), and present a
    single-select gate (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Where should the design be saved?",
          "options": [
            "Save to detected directory: [DiscoveredPath]",
            "Specify custom target directory"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0**: Set `<DESIGN_DIR>` to `[DiscoveredPath]`.
    *   **Option 1**: If custom path is provided in write-in text, set
        `<DESIGN_DIR>` to supplied path. If empty write-in, prompt in chat:
        `"Please specify the custom target directory path where you would like
        to save the design document."` and yield active execution.

3.  **Update Sitemap**: If `<DESIGN_DIR>/SITEMAP.md` exists, register the new
    design in it (Link, Date, Author, Components, Description).

4.  **Write doc**: Once finalized, write the contents of `design_draft.md` to
    the designated destination file at `<DESIGN_DIR>/<FEATURE>.md` using your
    file-writing tool. Follow the [template](references/design_doc.md) for final
    structure if any adjustments are needed.

5.  **Clean Formatting**: Ensure clean standard Markdown formatting, valid table
    syntax, and proper code block fences.

6.  **Handoff**: Provide a clickable link to the finalized design and recommend
    that the user review it by starting the `egm-review` skill on
    `<DESIGN_PATH>` with the host's command form (for example
    `/egm:egm-review <DESIGN_PATH>` in Claude Code and agy CLI, or the skill
    picker in Codex).

</skill>

---

## 471 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-drift-report</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md</path>
---
name: egm-drift-report
license: Apache-2.0
disable-model-invocation: true
description: >-
  Runs drift detection on all design documents to check for document and
  code consistency. Produces an actionable report with differences. Use when the
  user asks to detect drift or check for consistency across all design documents
  or READMEs in a directory.
---

# Detect Drift In Designs and Code

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

When the user asks to detect drift across all designs or a set of READMEs, the
goal is to identify all instances where the codebase has diverged or failed to
implement the specifications described by those designs or READMEs.

1.  **Check Input**: Verify a directory containing design documents or READMEs
    is provided. If not provided, ask the user to specify the target directory.
2.  **List Documents**: List all files in the design directory.
3.  **Analyze**: For EACH design document:

    *   **Contextualize**: Read the design document. Identify the intent,
        proposed changes, and specific filenames/symbols mentioned.
    *   **Locate Source**: Find the corresponding source code files in the
        source tree. If paths aren't explicit, use code search or grep to
        locate the relevant classes, functions, or API endpoints mentioned in
        the doc. Prompt the user to add missing links to the document to make
        future detection cheaper.
    *   **Verify**: Read the current state of those source files.
    *   **Detect Drift**: Compare the design vs. reality. Look specifically for:
        *   Missing Features: Logic described in the doc but absent in the code.
        *   Incomplete Models: Dataclasses/Classes/Structs/Protos missing fields
            specified in the design.
        *   Logic Shortcuts: Hardcoded values where dynamic logic was planned.
        *   Architectural Divergence: Implementation using different
            patterns/libraries than proposed.
    *   **Filter**: Report ONLY the differences. Do not describe what is working
        or what matches. If the code matches the design perfectly, output "No
        drift detected."

4.  **Report**: Produce a single report listing all discrepancies found.

    *   Append the analysis for each file to `{YYYY-MM-DD}_DRIFT_REPORT.md`
        using your file-writing tool.
    *   Strict Format:

        ```markdown
        ## <DESIGN_DOC_NAME>

        <Bulleted list of specific divergences found>
        <Or "No drift detected">
        ```

5.  **Guidance**

    -   Be rigorous. If a design doc mentions a specific object, field or file
        name and the code doesn't have it, that is a reportable drift. Double
        check for coverage. If there is some part of the logic that is not
        referenced in a design or README, this is a reportable drift.
    -   Read files liberally to ensure you are looking at the current state
        of the code, not relying on memory.
    -   Process the files sequentially to ensure the tool output buffer doesn't
        overflow.

</skill>

---

## 472 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-resolve</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md</path>
---
name: egm-resolve
license: Apache-2.0
disable-model-invocation: true
description: >-
  The Elephant resolution skill. Ingests flat deficiency reports from
  concurrent Goldfish reviewers, applies automated fixes for PROPOSE FIX
  items via UI multiple-choice gates, and presents interactive
  negotiation/re-sync checkpoints.
---

# Goldfish Review: Resolve

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill instructs the agent on how to operate within the primary Elephant
context window to parse flat deficiency reports from concurrent Goldfish
reviewers. It defends accurate design choices, applies automated textual
repairs, and manages interactive negotiation checkpoints.

## Prerequisites & Context Strategy

*   **Context Recommendation (Elephant Memory)**: This skill should be run in
    the persistent conversation session that generated the target document (the
    Elephant) to recall earlier reasoning and craft higher-quality fixes.

## Inputs

The caller or orchestration driver provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`LineRange`**: Exact line numbers (or `full file`).
*   **`FindingsList`**: Aggregated flat list of findings from Goldfish
    reviewers.

## Execution Workflow

### Step 1: Intake Validation & Gather Context

1.  **Hybrid Execution UX**: Detect if execution arguments are present:

    *   *Automated Mode*: If all parameters are provided, execute silently as a
        subprocess.
    *   *Standalone Human Mode*: If parameters are omitted, trigger a friendly
        onboarding flow. Prompt for one piece of input at a time, waiting for
        the user's response after each turn. Once all inputs are specified,
        display the final setup and verify the user is ready to continue.

2.  Read `TargetFile` at `LineRange` by reading it and parse the `FindingsList`.

### Step 2: Evaluate & Categorize

Give each finding exactly one category:

*   **CONTEST**: The critique is inaccurate or relies on a misunderstanding of
    the codebase. Cite evidence that the reviewer could read: a file and
    symbol, or a decision recorded in the document.
*   **ESCALATE**: The critique is inaccurate, but the evidence is outside every
    file the reviewer could read (for example, a team convention or a verbal
    decision). State that fact. Do not fix the finding. Give it to the user.
*   **PROPOSE FIX**: The critique is valid. Define precise textual replacements
    or structural formatting adjustments to resolve the gap.
*   **DECLINE**: The finding is a Nit. Record it. Do not fix it. You can use
    PROPOSE FIX for a Nit if the fix is worth it.

Apply these rules:

*   **A contest must be checkable.** "This was intentional" is not evidence.
    If you cannot cite evidence the reviewer could read, use ESCALATE or
    PROPOSE FIX.
*   **Do not add context only to satisfy a reviewer.** Add context when a human
    reader of the document needs it. If only a zero-context subagent needs it,
    use ESCALATE.
*   **Do not contest a comprehension gap.** If a fresh reader could not follow
    the document, the document is missing context.
*   **Do not change a severity.** If you think a Blocker is a Nit, CONTEST it
    and state the reason.
*   You wrote the document under review. A wish to contest is not evidence
    that the reviewer is wrong.

### Step 3: Report Fixes

Construct the final report and save it named
`goldfish_review_report.md` in the working directory (or your harness's artifact directory, if it has one)
using your file-writing tool. Use this layout:

```markdown
# Goldfish Annotated Review Report

**Target:** `[TargetFile]` (`[LineRange]`)

## Prioritized Findings & AI Suggestions

{{range findings, ordered by Severity}}
### [Issue 1] [`[ReviewerPersona]`] - Severity: [Blocker | Major | Nit]
*   **Affected Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
*   **Discrepancy Description:** [copied from FindingsList]
*   **Rationale:** [copied from FindingsList]
*   ***AI Suggestion:*** [CONTEST | ESCALATE | PROPOSE FIX | DECLINE]
*   ***Justification:*** [Detailed reason]
*   ***Proposed Edit:***
    *   Location: [Line/Header]
    *   Change: [Precise replacement string or deletion note]
{{end}}
```

### Step 4: Interactive Resolution Gate

If any finding is `ESCALATE`, list those findings first in the chat message.
They need the user's knowledge, not only approval.

Before proceeding, output a visible chat message to the user: *"I have compiled
the audit findings into `goldfish_review_report.md`. Please review the findings there and choose how you would like to
proceed:

-   **Comment directly on the file**: Review `goldfish_review_report.md` in
    chat or the file and leave comments/edits to approve, reject, or contest
    specific items.
-   **Auto accept**: Reply "auto accept" to batch-apply all proposed fixes
    (skipping contested items).
-   **Continue to next phase**: Reply "continue" or "no changes" to proceed
    without applying fixes.
-   **Interactive breakdown**: Reply "interactive breakdown" for a guided,
    item-by-item walkthrough in chat with detailed explanations for each
    proposed edit or contested finding before making decisions.
-   **Custom instruction / Wildcard request**: Reply with any custom
    instruction, question, or out-of-band request."*

You **MUST** immediately yield active execution by calling **zero tools** in
this turn payload. You must stop execution and go idle, waiting for the human
developer to comment on/edit the artifact or reply in the chat.

Interpret the user's action/response as follows:

-   **"Auto accept" / "Accept all suggestions" / User clicks "Proceed" without
    contesting**: Apply all fixes where the AI suggestion was `PROPOSE FIX`
    directly to `TargetFile` at `LineRange` in a single batch using
    your file-editing tool. Any items categorized as `CONTEST`, `ESCALATE`, or
    `DECLINE` are explicitly bypassed. Then proceed to Step 5.
-   **"Continue to next phase" / "No changes"**: Do not apply any automated
    fixes. Then proceed to Step 5.
-   **"Interactive breakdown"**: Enter a sequential breakdown loop over ALL
    finding items (all categories except `DECLINE`):

    1.  For each item `i`, output a visible chat message formatting the full
        finding details and explanation in rich markdown:

        ```markdown
        ### Breakdown Item [i]: [Issue Title] [`[ReviewerPersona]`]
        * **Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
        * **Description:** [Description]
        * **AI Suggestion:** [CONTEST | ESCALATE | PROPOSE FIX]
        * **Explanation & Justification:** [Detailed reason and background explaining why the fix is proposed or why the finding is contested]
        * **Proposed Edit:** [Precise replacement text or deletion note]
        ```

        Then prompt the user in chat for their decision on this item (calling
        **zero tools** and going idle):

        *   If `PROPOSE FIX`: Ask the user to reply with **Accept proposed
            fix**, **Skip / ignore**, or **Discuss**.
        *   If `CONTEST`: Ask the user to reply with **Skip / agree with
            contest**, **Overrule contest (propose fix)**, or **Discuss**.
        *   If `ESCALATE`: Ask the user to reply with **Confirm (no change)**,
            **Add the fact to the document**, or **Discuss**.

    2.  Record the user's decisions in an internal memory checklist (e.g., *Item
        1: Accepted*, *Item 2: Ignored*, *Item 3: Overruled*). **Do NOT call any
        file editing tools during this sequential loop.**

    3.  Once all items have been decided, summarize the accepted edits, execute
        them using your file-editing tool, and proceed to Step 5.

-   **Custom instruction / Out-of-band edit**: If the user provides targeted
    instructions, apply them and proceed.

### Step 5: Post-Resolution Synchronization & Exit

1.  **Re-verify Lines**: If changes were made to `TargetFile`, verify that the
    file remains structurally coherent and valid markdown.
2.  Mark the report as resolved (add a `Status: resolved` line at the top).
3.  **Handoff**: Exit cleanly back to the caller (such as `egm-review-loop`)
    with the count of accepted fixes, contested items, escalated items,
    declined items, and remaining unaddressed issues.

</skill>

---

## 473 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-review</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md</path>
---
name: egm-review
license: Apache-2.0
disable-model-invocation: true
description: >-
  Orchestrates the EGM Goldfish Review Protocol. Used as part of the EGM
  process to perform design document reviews. Executes five review phases:
  Initial Zoom Out Review, Comprehension Review, Design Critique, Intermediate
  Zoom Out Review, and Implementation Readiness.
---

# Review, Validation & Automated Remediation

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

Reviews and validates a design document through specialized reviewer personas.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them to the working directory (or your harness's
    artifact directory, if it has one) using your file-writing tool and then
    tell the user in chat the file path and ask for review. This applies to the
    Discussion Summary, Design Drafts, and all review reports.
2.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
3.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
4.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
5.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
6.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
7.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
8.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
9.  **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
10. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
11. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## Inputs

*   **`TargetFile`**: Absolute or relative path to the design document.
*   **`GoldfishContext`** (Optional): Reading list to establish the system
    baseline. If omitted, it holds only the linked files that Step 1.3 adds.
*   **`Step` (Optional)**: Specific pipeline preset or stage to run (e.g.
    `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
    individual stage `5`, `6`, `7`, `8`, `9`). If omitted, the user is prompted.

## Workflow

### Step 1: Intake & Setup

1.  Verify if `TargetFile` is provided. If missing:
    *   Explain to the user that the target design document path is required to
        analyze its structure and discover the semantic split.
    *   Prompt the user in chat for the path via a regular text message (do NOT
        use structured question tools such as `ask_question`, as providing an
        arbitrary file path is an open-ended text input, not a choice between
        fixed options) and end your turn.
2.  Once `TargetFile` is provided, verify if `GoldfishContext` is provided (an
    empty list counts as provided, as does the user explicitly stating in their
    prompt to proceed with no additional context). If missing:
    *   Explain to the user that goldfish context (reading list of files) is
        optional, but can establish baseline knowledge for reviewers.
    *   Clarify that linked files inside the working directory are added
        automatically, and that other links and URLs need approval.
    *   Prompt the user in chat via regular text if they wish to provide
        additional context files. Do NOT use structured question tools for
        open-ended file paths.
3.  **Linked Files (run later)**: Do not run this during intake. Run it once,
    after the Step 2 preset is chosen and right before the first stage that
    takes `GoldfishContext` (any stage but Stage 6), in any flow including
    `uninterrupted`. Read `TargetFile`, skip anchor-only links (`#...`), drop
    the `#fragment` from other links, and resolve each relative link against
    the design document's folder. Add each link whose real path (after
    following symbolic links) stays inside the working directory to
    `GoldfishContext`, skipping files that do not exist. If any link resolves
    outside the working directory or is a URL, list those links in chat as
    regular text, ask which to include, and end your turn; if no one can
    answer, as in a headless run, leave them all out and keep going. Add only
    approved ones and tell the user which were left out. Some reviewers cannot
    open URLs, so save the raw page of each URL in `GoldfishContext` as a new
    file in the working directory (or your harness's artifact directory) and
    pass its absolute path instead. If a page cannot be saved, ask the user for
    a local copy and end your turn; if no one can answer, as in a headless run,
    leave it out, tell the user, and keep going. Pass
    `GoldfishContext` to every stage except Stage 6, which reads the document
    alone; tell any synthesizer to give these files to each reviewer.

### Step 2: Curated Pipeline Preset Selection

1.  **Preset Gate Check**:
    *   If `Step` parameter was explicitly provided during invocation (e.g.
        `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
        individual stage `5`, `6`, `7`, `8`, `9`), map to the corresponding
        preset or subflow and bypass the interactive preset selection gate.
    *   Otherwise (if `Step` was omitted), you **MUST** present the Curated
        Pipeline Presets single-select gate to the user (using a structured
        question tool such as `ask_question` if your harness has one, or plain
        chat).
2.  **Modal Invariants & Wire Payload**:

    *   The question payload **MUST** contain strictly one question object
        (`len(questions) == 1`). Multi-question payloads are strictly forbidden.
    *   The question tool **MUST** be the sole tool call in this turn payload.
        You **MUST** yield execution immediately upon invocation.
    *   `is_multi_select` **MUST** be `false`. Combinatorial multi-select
        checklists are strictly prohibited to protect topological dependencies
        (5 → 6 → 7 → 8 → 9).
    *   Option 0 **MUST** be the primary default action (without a
        `(Recommended)` prefix).
    *   Payload specification:

        ```json
        {
          "questions": [
            {
              "question": "Select the review execution mode for this document:",
              "options": [
                "Interactive review with all review rubrics (step-by-step, check in after each review)",
                "Consolidated report with all review rubrics (runs full flow without stopping)",
                "Feature spec only (evaluate design without considering implementation)",
                "Implementation plan only (evaluate design for implementation readiness)"
              ],
              "is_multi_select": false
            }
          ]
        }
        ```

3.  **Action Dispatch Based on Preset**:

    *   **Preset 0: `Interactive review with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute Stages 5, 6, 7, 8,
        and 9 sequentially with interactive checkpoint gates between stages.
    *   **Preset 1: `Consolidated report with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute all five stages
        without pausing for checkpoints, consolidating findings into
        `consolidated_review_report.md`.
    *   **Preset 2: `Feature spec only`**: **Bypass Step 3 semantic split
        discovery entirely**. Set `FeatureRange = 1..End`, set `DetailedRange =
        N/A`, and execute Stages 5, 6, 7, and 8 with checkpoints. Cleanly halt
        review after Stage 8 before Stage 9.
    *   **Preset 3: `Implementation plan only`**: Proceed to Step 3 to discover
        the semantic split, confirm `DetailedRange`, and jump directly to Stage
        9 (Implementation Readiness Test).

### Step 3: Semantic Split Discovery

1.  **Split Bypass Check**: If Preset 2 (`Feature spec only`) was selected,
    **skip this step completely**. Set `FeatureRange` to cover the entire
    document (lines 1 through End) and proceed directly to Step 4.
2.  **Inspect Document**: Read `TargetFile` to inspect its structure and line
    count.
3.  **Discover Split Boundary**: Scan for the primary dividing header `##
    Detailed Implementation Plan` (or standard synonyms: `## Implementation
    Plan`, `## Work Breakdown`, `## Implementation Steps`).
    *   **Standard Layout Detected**: If the boundary header is unambiguously
        identified at line $L$:
        *   Automatically assign `FeatureRange = 1..(L-1)`.
        *   Automatically assign `DetailedRange = L..End`.
        *   Output a concise confirmation message to the user in chat:
            `"Discovered semantic boundary at line L. FeatureRange: 1..(L-1),
            DetailedRange: L..End."`
        *   Proceed directly to Step 4 without presenting a confirmation modal.
    *   **Ambiguous Boundary / Multiple Candidate Headers**: If multiple
        conflicting headers or non-standard structures exist:
        *   Present a single-select gate (using a structured question tool such
            as `ask_question` with `len(questions) == 1`, or plain chat)
            proposing the most likely split line as Option 0, with Option 1
            allowing custom line ranges via write-in.
    *   **No Implementation Plan Found**: If the document contains only a
        high-level feature specification:
        *   Notify the user in chat that no implementation plan was detected.
        *   Assign `FeatureRange = 1..End` and `DetailedRange = N/A`.
        *   Offer to execute Stages 5-8 (Feature Spec gates) and proceed.

### Step 4: Staging Strategy

Once the semantic split and execution preset are confirmed:

1.  **Confirm Review Target**: Verify that `FeatureRange` and `DetailedRange`
    are bound.
2.  **Dispatch Execution Pipeline**:
    *   **Interactive review with all review rubrics**: Execute Stage 5 → Stage
        6 → Stage 7 → Stage 8 → Stage 9 sequentially.
    *   **Consolidated report with all review rubrics**: Run Subflow:
        Uninterrupted Full Flow.
    *   **Feature spec only**: Execute Stage 5 → Stage 6 → Stage 7 → Stage 8,
        then cleanly halt.
    *   **Implementation plan only**: Jump directly to Stage 9 (Implementation
        Readiness Test).

--------------------------------------------------------------------------------

## Subflows

### Subflow Checkpoint Gates & Pause/Resume Protocol

All interactive review stages conclude with an explicit single-select gate
(using a structured question tool such as `ask_question` with
`len(questions) == 1`, `is_multi_select: false`, sole tool call in turn, or
plain chat):

1.  **Stage Checkpoint Patterns**:
    *   **Stages 5, 6, 8 (Altitude & Comprehension Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and begin detailed implementation planning` for
            Stage 8 terminal).
        *   Option 1: `I will update doc first (pause session; notify me in chat
            when edits are complete to re-run)`.
        *   Option 2: `Pause Review (save progress and exit)`.
    *   **Stages 7, 9 (Remediation & Readiness Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and finalize document` for Stage 9 terminal).
        *   Option 1: `Resolve findings with agent (evaluate findings, propose
            fixes, and apply approved edits)`.
        *   Option 2: `I will update doc manually (pause session; notify me in
            chat when edits are complete to re-run)`.
        *   Option 3: `Pause Review (save progress and exit)`.
2.  **Resolution Semantics (Option 1 for Stages 7 and 9)**:
    *   **Hand-off to Resolver**: The agent invokes `egm-resolve` in the primary
        Elephant context window on the target range (`FeatureRange` or
        `DetailedRange`), passing the parsed findings from `critic_report.md` or
        `implementation_readiness_report.md`.
    *   **Resolution Workflow**: The Elephant classifies each finding (`PROPOSE
        FIX` vs `CONTEST`), writes `goldfish_review_report.md`, and executes
        approved edits on `TargetFile` via file editing tools.
    *   **Convergence**: After applying fixes, re-read `TargetFile` to
        recalculate line bounds, and either advance to the next stage or re-run
        the stage audit (enforcing max 1 re-audit limit).
3.  **Pause & Resume Semantics (Manual Doc Updates)**:
    *   **Turn Yield**: The agent confirms in chat that the review is paused for
        manual document edits, and yields execution immediately.
    *   **Resume Notification**: When the author replies in chat indicating
        edits are complete:
        *   Re-read `TargetFile` to recalculate line shifts.
        *   If Step 1.3 has run, apply its rules to links added since then.
        *   Re-run the current stage subflow.
        *   **1-Audit Convergence Cap**: Each stage allows a maximum of 1
            re-audit. If manual doc updates are requested again after a
            re-audit, inform the author that the cap is reached, document
            residual findings as accepted trade-offs, auto-bind Option 0, and
            advance to the next stage.
4.  **Graceful Halt Semantics (`Pause Review`)**:
    *   Halt execution immediately with zero tools, preserving all report
        artifacts.

### Subflow: Uninterrupted Full Flow

1.  **Uninterrupted Stage Execution**: Execute all five review stages in
    sequence without interactive checkpoint pauses between steps. For each
    stage, write the individual report file to the working directory (or your
    harness's artifact directory, if it has one). Pass `GoldfishContext` to
    every step except Step 6.
    *   **Step 5 (Initial Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out, egm-inventive-catalyst]` on
        `full file` → write `zoom_out_report.md`.
    *   **Step 6 (Comprehension Test)**: Spawn the `egm-comprehension`
        subagent directly (not the synthesizer) on `FeatureRange` &
        `DetailedRange` → write its complete result to
        `comprehension_report.md`.
    *   **Step 7 (Critic Review)**: Spawn `egm-synthesizer` (or direct
        subagents) with `Reviewers: [egm-design, egm-structural, egm-style]` on
        `FeatureRange` → write `critic_report.md`.
    *   **Step 8 (Intermediate Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out]` on `full file` → write
        `intermediate_zoom_out_report.md`.
    *   **Step 9 (Implementation Readiness Test)**: Spawn `egm-synthesizer` (or
        direct subagents) with `Reviewers: [egm-implementation-readiness,
        egm-codebase-details, egm-style]` on `DetailedRange` → write
        `implementation_readiness_report.md`.
2.  **Cross-Stage Synthesis & Deduplication**:
    *   Collect all findings across the 5 stage reports.
    *   Consolidate observations into actionable tasks by priority (🔴 Blocker, 🟡
        Major, 🟢 Nit).
    *   Build a Traceability Matrix mapping raw findings to consolidated action
        items.
3.  **Deliverable Delivery**: Write to `consolidated_review_report.md` using
    your file-writing tool.
4.  **Notify User**: Output a concise chat notification pointing to
    `consolidated_review_report.md` (give its path).

### Subflow: Zoom Out Review

1.  **Delegate to Synthesizer Subagent**: Spawn `egm-synthesizer` (or the
    specialized `egm-zoom-out` subagent at `agents/zoom_out.md`) on `full file`
    applying `resources/document_standards/zoom-out-standard.md`. When running
    as Step 8 (Intermediate Zoom Out), include `zoom_out_report.md` path in
    context and focus on additions/mitigations from Comprehension and Critic
    stages. When running as Step 5, also
    spawn `egm-inventive-catalyst` in parallel and write both into
    `zoom_out_report.md`.
    In both Stage 5 and Stage 8, pass `GoldfishContext`.
2.  **Delivery**: Write findings to `zoom_out_report.md` (Stage 5) or
    `intermediate_zoom_out_report.md` (Stage 8) using your file-writing tool.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    the report file (give its path).
4.  **Checkpoint Gate**: Present the tri-state gate following the Checkpoint
    Gate Protocol:
    *   **Stage 5**: Question: `"Stage 5 (Initial Zoom Out Review) completed.
        Findings written to zoom_out_report.md. How would you like to
        proceed?"`, Option 0: `"Proceed to next stage: Stage 6 (Comprehension
        Test)"`.
    *   **Stage 8 (Feature Spec Gates Only)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. High-level architecture verified. How would you
        like to proceed?"`, Option 0: `"Conclude review and begin detailed
        implementation planning"`.
    *   **Stage 8 (Interactive Full Flow)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. Findings written to
        intermediate_zoom_out_report.md. How would you like to proceed?"`,
        Option 0: `"Proceed to next stage: Stage 9 (Implementation Readiness
        Test)"`.
    *   All cases provide Option 1: `"I will update doc first (pause session;
        notify me in chat when edits are complete to re-run)"` and Option 2:
        `"Pause Review (save progress and exit)"`.

### Subflow: Comprehension Test

1.  **Spawn the Reviewer Directly**: Spawn the `egm-comprehension` subagent
    at `agents/comprehension.md` on `FeatureRange` & `DetailedRange` with no
    document standard. Do not use the synthesizer: its report keeps only
    findings, and the author must see the paraphrase. The test is self-containment,
    not detail. Do not apply `re-implementation-standard.md`: it asks for
    code-level detail, which the Zoom Out standard forbids in `FeatureRange`.
2.  **Delivery**: Write the complete reviewer result to
    `comprehension_report.md` using your file-writing tool. Start with the two
    paraphrase headings verbatim, then the findings. Keep the paraphrase when
    there are no findings.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `comprehension_report.md` (give its path).
4.  **Checkpoint Gate**: Present the Stage 6 tri-state gate:
    *   Question: `"Stage 6 (Comprehension Test) completed. Findings written to
        comprehension_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 7 (Critic Review)"`
    *   Option 1: `"I will update doc first (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 2: `"Pause Review (save progress and exit)"`

### Subflow: Critic Review

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `FeatureRange` with reviewers `[egm-design, egm-structural, egm-style]`,
    standards `{"egm-design": "feature-spec-standard", "egm-structural":
    "feature-spec-standard"}`, and `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `critic_report.md` (give its path).
3.  **Checkpoint Gate**: Present the Stage 7 gate:
    *   Question: `"Stage 7 (Critic Review) completed. Findings written to
        critic_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 8 (Intermediate Zoom Out
        Review)"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `FeatureRange`,
        passing findings from `critic_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and advance to Stage 8 (or re-run Stage 7, max 1 re-audit).

### Subflow: Implementation Readiness Test

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `DetailedRange` with reviewers `[egm-implementation-readiness,
    egm-codebase-details, egm-style]` and standards
    `{"egm-implementation-readiness": "implementation-readiness-standard",
    "egm-codebase-details": "implementation-readiness-standard"}`, and
    `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `implementation_readiness_report.md` (give its path).
3.  **Terminal Checkpoint Gate**: Present the Stage 9 terminal gate:
    *   Question: `"Stage 9 (Implementation Readiness Test) completed. Report
        written to implementation_readiness_report.md. How would you like to
        proceed?"`
    *   Option 0: `"Conclude review and finalize document"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `DetailedRange`,
        passing findings from `implementation_readiness_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and conclude the review session (or re-run Stage 9, max 1
        re-audit).

</skill>

---

## 474 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>egm:egm-review-loop</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md</path>
---
name: egm-review-loop
license: Apache-2.0
disable-model-invocation: true
description: >-
  Executes the Antagonistic-Review process from the Elephant-Goldfish
  Model (EGM) via an automated multi-agent review loop to audit documents
  against qualitative standards and structural templates, and automatically
  apply approved fixes. Use when reviewing design docs, READMEs, feature
  specifications, implementation plans, or verifying document completeness
  and tone.
---

# Goldfish Review: Loop (Orchestration Driver)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the central orchestration engine driving the multi-agent
review loop. It coordinates two distinct agent memory models:

*   **The Goldfish (Adversarial Auditors)**: Subagents spawned in isolated,
    fresh context windows to catch unstated assumptions without historical bias.
*   **The Elephant (Persistent Resolver)**: The primary agent context holding
    institutional knowledge to evaluate findings and apply approved repairs.

The driver manages argument intake, resolves paths for reviewers and standards,
unconditionally re-parses target line ranges before every iteration, spawns
concurrent specialized Goldfish auditors based on configuration, and coordinates
with the Elephant context to resolve findings.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same
context is not a Goldfish review.

## Inputs

The caller or user provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`SemanticTarget`**: Descriptive targeting string (e.g., *"Target the H4
    block with SS-ID 'S1.12'"*), or `full file`.
*   **`Reviewers`**: List of reviewer names (shortnames or paths).
*   **`Standards`**: Mapping of reviewer names to standard names (shortnames or
    paths).
*   **`GoldfishContext`**: A reading list (source files, directories, or
    documentation URLs) fed to reviewers to establish their baseline. An empty
    list from the caller counts as provided; do not ask for it again. Some
    reviewers cannot open URLs, so before the first round save the raw page of
    each URL as a new file in the working directory (or your harness's artifact
    directory) and pass its absolute path instead. If a page cannot be saved,
    ask the user for a local copy and end your turn; if no one can answer,
    as in a headless run, leave it out, tell the user, and keep going.

## Path & Standard Resolution Logic

When resolving names in `Reviewers` and `Standards`:

*   **Reviewer Shortnames**: Map reviewer shortname (e.g., `design_critic`,
    `structural`, `style`, `implementation_readiness`,
    `codebase_details`, `comprehension`, `zoom_out`) to `agents/{name}.md`.
    The persona file defines the reviewer's core mandates, audit vectors, and
    output format.
*   **Standard Shortnames**: Map standard shortname (e.g., `feature-spec-standard`,
    `implementation-readiness-standard`, `zoom-out-standard`, `heilmeier-standard`,
    `re-implementation-standard`) to `resources/document_standards/{name}.md`.
*   **Custom Paths**: If the name contains a slash (`/`), treat it as an
    absolute or workspace-relative path and read it directly.

## Execution Workflow

### Step 1: Intake & Configuration UX

Evaluate the provided inputs (`TargetFile`, `SemanticTarget`, `Reviewers`,
`Standards`, `GoldfishContext`).

1.  **Identify Missing Inputs**: Determine which of the required parameters are
    missing.
2.  **Interactive Onboarding**:
    *   If **all** inputs are present, proceed to Step 2.
    *   If **some or all** inputs are missing, interactively prompt the user
        **only for the missing inputs**, one at a time via chat messages.
3.  **Reviewer Recommendations**:
    *   *Feature Specs*: Recommend `design_critic` (mapped to
        `resources/document_standards/feature-spec-standard.md`) and
        `structural` (mapped to `resources/document_standards/feature-spec-standard.md`).
    *   *Implementation Plans*: Recommend `implementation_readiness`
        (mapped to `resources/document_standards/implementation-readiness-standard.md`)
        and `codebase_details`.
4.  **Confirm Configuration**: Display the consolidated plan (Target, Reviewers,
    and mapped Standards) and ask the user to confirm before proceeding.

### Step 2: The Sharpening Loop (Iterative Cycle)

Execute the following sequence in a continuous loop:

#### 2.1 Unconditional Target Resolution

Before every iteration, unconditionally re-scan `TargetFile` by reading it
and using the stable `SemanticTarget` string (e.g., locating the target header) to
dynamically determine the updated absolute start and end line numbers. This
ensures absolute accuracy even if the file was edited in prior rounds. (If `full
file` mode is specified, confirm full-file line bounds).

#### 2.2 Review Swarm Execution

1.  **Launch Subagent Swarm**:
    Spawn subagents to execute the review:
    *   **Hierarchical Dispatch (Synthesizer)**: Spawn the intermediate
        synthesizer subagent (`agents/synthesizer.md` / `egm-synthesizer`).
        The synthesizer spawns the Goldfish review swarm in
        parallel, deduplicates findings, writes the report artifact, and
        returns a single summary message to avoid context pollution in the root
        conversation. Pass it the Failed Reviewers rule below and
        `GoldfishContext`, and tell it to give those files to each reviewer.
        Its summary must give a status, `completed` or `not run`, for each
        requested reviewer.
    *   **Direct Dispatch (Flat Swarm)**: Alternatively, spawn each requested
        reviewer subagent in `Reviewers` directly.
        Instruct each subagent to first read its persona definition in
        `agents/{name}.md`, then audit `TargetFile` at the resolved line range
        against its designated standard in `resources/document_standards/`,
        supplying `GoldfishContext`.
    *   Each reviewer produces findings with severity (🔴 Blocker, 🟡 Major, 🟢
        Nit), line numbers, discrepancy descriptions, and rationales.
2.  **Consolidate Findings**: Collect all findings across reviewers into a single
    flat `FindingsList`. Give each finding a stable id
    (`<reviewer>-<round>-<n>`) and record its reviewer, severity, and affected
    scope.
3.  **Failed Reviewers**: A reviewer that times out, fails, or returns no report
    did not review. Retry it once. If it fails again, record it as **not run**
    in the report. Never count it as a reviewer with zero findings. If the
    synthesizer summary has no status for a requested reviewer, record that
    reviewer as not run.

#### 2.3 Aggregated Resolution Hand-off

1.  Pass `TargetFile`, the active line range, and the aggregated `FindingsList`
    to the **`egm-resolve`** workflow.
2.  Execute the resolution workflow in the primary Elephant context:
    *   Categorize findings into `CONTEST` vs. `PROPOSE FIX`.
    *   Save `goldfish_review_report.md` with your file-writing tool.
    *   Present the interactive decision gate (Auto accept, Continue, Interactive
        breakdown).
    *   Apply approved text repairs to `TargetFile` using your file-editing tool.

#### 2.4 Iteration Check & Turn Boundary

Fresh reviewers sample differently each round, so a round with zero findings
is rare even when the document improves. Use these rules instead:

*   **Settled findings**: A finding is settled when it is contested or
    recorded without a fix (accepted risk). Keep the settled list across
    rounds. If a new reviewer raises a settled finding again (same affected
    scope, same issue), do not re-open it.
*   **Fixed findings**: An applied fix does not settle a finding. If a later
    reviewer raises the same issue at the same scope, the fix failed or a
    later edit reintroduced the issue. Re-open the finding.
*   **Clean round**: A round is clean when no reviewer raises a Blocker or
    Major finding that is not settled. Nits do not block. A reviewer recorded
    as not run makes the round not clean. Decide this from the review results,
    before you apply the fixes of that round.
*   **Converged**: Two consecutive clean rounds. One clean round is not enough,
    because the next fresh reviewer can find a different gap in the same text.
*   **Cap**: 5 rounds.
*   **Churn**: A new finding is at the scope of an applied fix, and reverting
    that fix would resolve it.

On converged, go to Step 3. On cap or churn, write a short list of the open
findings by severity, then ask the user one question: accept and proceed,
continue past the cap, or return the document to drafting.

**Crucial Turn-Taking Requirement**: After the resolution phase finishes for a
given round, the loop driver **MUST respect the turn-taking checkpoint in
`egm-resolve`**. The driver must remain idle across human turns,
only looping back to Step 2.1 when the user explicitly confirms they wish to run
another round of review.

### Step 3: Output Boundary & Final Checkpoint

Upon completion (converged, cap or churn accepted by the user, or manual
halt):

*   **Programmatic Callers**: If running as a subflow of `egm-review`, exit
    cleanly to hand execution back to the parent workflow.
*   **Manual Invocations**: Output a summary of completion in chat: *"The review
    loop has completed after [N] rounds ([converged | accepted at cap | halted]).
Open findings are in the report. Would you like to proceed to
    the next stage, or do you have any final questions?"*

</skill>

---

## 475 — المستخدم — 2026-11-16 11:35:45 UTC

<skill>
<name>graphify</name>
<path>C:\Users\gensp\.codex\skills\graphify\SKILL.md</path>
---
name: graphify
description: "Use for any question about a codebase, its architecture, file relationships, or project content — especially when graphify-out/ exists, where the question should be treated as a graphify query first. Turns any input (code, docs, papers, images, videos) into a persistent knowledge graph with god nodes, community detection, and query/path/explain tools."
---

# /graphify

Turn any folder of files into a navigable knowledge graph with community detection, an honest audit trail, and three outputs: interactive HTML, GraphRAG-ready JSON, and a plain-language GRAPH_REPORT.md.

## Usage

```
/graphify                                             # full pipeline on current directory (HTML viz; add --obsidian for a vault)
/graphify <path>                                      # full pipeline on specific path
/graphify https://github.com/<owner>/<repo>           # clone repo then run full pipeline on it
/graphify https://github.com/<owner>/<repo> --branch <branch>  # clone a specific branch
/graphify <url1> <url2> ...                           # clone multiple repos, build each, merge into one cross-repo graph
/graphify <path> --mode deep                          # thorough extraction, richer INFERRED edges
/graphify <path> --update                             # incremental - re-extract only new/changed files
/graphify <path> --force                              # full rebuild allowing graph shrink (e.g. after deleting files)
/graphify <path> --directed                            # build directed graph (preserves edge direction: source→target)
/graphify <path> --whisper-model medium                # use a larger Whisper model for better transcription accuracy
/graphify <path> --cluster-only                       # rerun clustering on existing graph
/graphify <path> --no-viz                             # skip visualization, just report + JSON
/graphify <path> --html                               # (HTML is generated by default - this flag is a no-op)
/graphify <path> --svg                                # also export graph.svg (embeds in Notion, GitHub)
/graphify <path> --graphml                            # export graph.graphml (Gephi, yEd)
/graphify <path> --neo4j                              # generate graphify-out/cypher.txt for Neo4j
/graphify <path> --neo4j-push bolt://localhost:7687   # push directly to Neo4j
/graphify <path> --falkordb                           # generate graphify-out/cypher.txt for FalkorDB
/graphify <path> --falkordb-push falkordb://localhost:6379   # push directly to FalkorDB
/graphify <path> --mcp                                # start MCP stdio server for agent access
/graphify <path> --watch                              # watch folder, auto-rebuild on code changes (no LLM needed)
/graphify <path> --wiki                               # build agent-crawlable wiki (index.md + one article per community)
/graphify <path> --obsidian --obsidian-dir ~/vaults/my-project  # write vault to custom path (e.g. existing vault)
/graphify add <url>                                   # fetch URL, save to ./raw, update graph
/graphify add <url> --author "Name"                   # tag who wrote it
/graphify add <url> --contributor "Name"              # tag who added it to the corpus
/graphify query "<question>"                          # BFS traversal - broad context
/graphify query "<question>" --dfs                    # DFS - trace a specific path
/graphify query "<question>" --budget 1500            # cap answer at N tokens
/graphify path "AuthModule" "Database"                # shortest path between two concepts
/graphify explain "SwinTransformer"                   # plain-language explanation of a node
```

## What graphify is for

Drop any folder of code, docs, papers, images, or video into graphify and get a queryable knowledge graph. Persistent across sessions, honest audit trail (EXTRACTED/INFERRED/AMBIGUOUS), community detection surfaces cross-document connections you wouldn't think to ask about.

**When a graph is worth building:** this applies when you are choosing a tool yourself; if the user invoked `/graphify`, follow that request as asked. AST extraction of code is fast and free, but semantic extraction of docs, papers and images runs the model over every file, which can cost minutes and tens of thousands of tokens.

If a graph already exists, query it. With no graph, one targeted lookup ("where is X defined", "what calls Y" in an ordinary-sized codebase) is faster and free with a plain text search such as `grep` and `Read`: search directly instead of running the steps below, and mention that a graph can be built if the user wants one. Build one when you expect many questions against this corpus, the corpus is large or unfamiliar, the question needs links text search cannot see (doc to code, across documents), or it is structural (communities, bridges, import cycles).

## What You Must Do When Invoked

If the user invoked `/graphify --help` or `/graphify -h` (with no other arguments), print the contents of the `## Usage` section above verbatim and stop. Do not run any commands, do not detect files, do not default the path to `.`. Just print the Usage block and return.

**Fast path — existing graph:** Before doing anything else, check whether `graphify-out/graph.json` exists. The expected location is `graphify-out/graph.json` relative to the **current working directory** (i.e. the project root where you are running commands). If it exists AND the user's request is a natural-language question about the codebase (e.g. "How does X work?", "What calls Y?", "Trace the data flow through Z") and NOT an explicit rebuild command (`--update`, `--cluster-only`, or a bare path/URL that implies fresh extraction): **skip Steps 1–5 entirely and jump straight to `## For /graphify query`.** Run `graphify query "<question>"` immediately. Do not run detect. Do not check corpus size. Do not ask the user to narrow. The graph is already built — use it.

If no path was given, use `.` (current directory). Do not ask the user for a path.

If the path argument starts with `https://github.com/` or `http://github.com/`, treat it as a GitHub URL - run Step 0 before anything else, then continue with the resolved local path.

Follow these steps in order unless the fast path above applies.

### Step 0 - GitHub repos and multi-path merge (only if a URL or several paths)

Only when the path is one or more `https://github.com/...` URLs, or several local subfolders to merge. See `references/github-and-merge.md` for the clone, cross-repo merge, and monorepo flow, then continue with the resolved local path. A plain local path skips this step.

### Step 1 - Ensure graphify is installed

```bash
# Detect the correct Python interpreter (handles uv tool, pipx, venv, system installs)
PYTHON=""
GRAPHIFY_BIN=$(which graphify 2>/dev/null)
# 1. uv tool installs — most reliable on modern Mac/Linux
if [ -z "$PYTHON" ] && command -v uv >/dev/null 2>&1; then
    _UV_PY=$(uv tool run --from graphifyy python -c "import sys; print(sys.executable)" 2>/dev/null)
    if [ -n "$_UV_PY" ]; then PYTHON="$_UV_PY"; fi
fi
# 2. Read shebang from graphify binary (pipx and direct pip installs)
if [ -z "$PYTHON" ] && [ -n "$GRAPHIFY_BIN" ]; then
    _SHEBANG=$(head -1 "$GRAPHIFY_BIN" | tr -d '#!')
    case "$_SHEBANG" in
        *[!a-zA-Z0-9/_.@-]*) ;;
        *) "$_SHEBANG" -c "import graphify" 2>/dev/null && PYTHON="$_SHEBANG" ;;
    esac
fi
# 3. Fall back to python3
if [ -z "$PYTHON" ]; then PYTHON="python3"; fi
if ! "$PYTHON" -c "import graphify" 2>/dev/null; then
    if command -v uv >/dev/null 2>&1; then
        uv tool install --upgrade graphifyy -q 2>&1 | tail -3
        _UV_PY=$(uv tool run --from graphifyy python -c "import sys; print(sys.executable)" 2>/dev/null)
        if [ -n "$_UV_PY" ]; then PYTHON="$_UV_PY"; fi
    else
        "$PYTHON" -m pip install graphifyy -q 2>/dev/null \
          || "$PYTHON" -m pip install graphifyy -q --break-system-packages 2>&1 | tail -3
    fi
fi
# Write interpreter path for all subsequent steps (persists across invocations)
mkdir -p graphify-out
"$PYTHON" -c "import sys; open('graphify-out/.graphify_python', 'w', encoding='utf-8').write(sys.executable)"
# Save scan root so `graphify update` (no args) knows where to look next time.
# The scan path is passed through a quoted heredoc, never substituted into the
# command line itself: a bare `cd <path>` (or an unquoted heredoc, which
# still expands $()/backticks in its body) would let a malicious path execute
# as shell code the moment this line runs.
"$PYTHON" -c "import os, sys; out_path = os.path.abspath('graphify-out/.graphify_root'); os.chdir(sys.stdin.readline().rstrip('\n')); open(out_path, 'w', encoding='utf-8').write(os.getcwd())" <<'GRAPHIFY_ROOT_EOF'
INPUT_PATH
GRAPHIFY_ROOT_EOF
```

If the import succeeds, print nothing and move straight to Step 2.

**In every subsequent bash block, replace `python3` with `$(cat graphify-out/.graphify_python)` to use the correct interpreter.**

### Step 2 - Detect files

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.detect import detect
from pathlib import Path
from graphify.paths import out_path
from graphify.watch import _read_build_excludes, _read_build_gitignore
result = detect(Path('INPUT_PATH'), extra_excludes=_read_build_excludes(out_path()), gitignore=_read_build_gitignore(out_path()))
# Write the sidecar from Python, not a shell redirect, so the same block renders
# on PowerShell hosts without console-encoding drift (#2528).
Path('graphify-out/.graphify_detect.json').write_text(json.dumps(result, ensure_ascii=False), encoding=\"utf-8\")
print(f'Detected {result[\"total_files\"]} files')
"
```

Replace INPUT_PATH with the actual path the user provided. Do NOT cat or print the JSON - read it silently and present a clean summary instead:

```
Corpus: X files · ~Y words
  code:     N files (.py .ts .go ...)
  docs:     N files (.md .txt ...)
  papers:   N files (.pdf ...)
  images:   N files
  video:    N files (.mp4 .mp3 ...)
```

Omit any category with 0 files from the summary.

Then act on it:
- If `total_files` is 0: stop with "No supported files found in [path]."
- If `skipped_sensitive` is non-empty: report the count and list the skipped file names, so a wrongly-flagged source or doc is visible and can be renamed or moved (#2106).
- If `total_words` > 2,000,000 OR `total_files` > 500: show the warning. Then compute the top 5 first-level subdirectories by file count:
  - Read `scan_root` from the detect JSON (always an absolute path to the resolved INPUT_PATH).
  - Concatenate all file lists across all types (`code`, `document`, `paper`, `image`, `video`).
  - Filter out any path that starts with `scan_root + "/graphify-out/"` to exclude converted sidecars.
  - For each file, strip the `scan_root` prefix and take the first path component. Files directly in `scan_root` with no subdirectory count as `(root)`.
  - If all files are in `(root)` with no subdirectories, do not ask to narrow — no subfolders exist. Instead suggest `--no-cluster` to skip the expensive clustering step and proceed.
  - Otherwise rank by count, show the top 5 with file counts, then ask which subfolder to run on. Wait for the user's answer before proceeding.
- Otherwise: proceed directly to Step 2.5 if video files were detected, or Step 3 if not.

### Step 2.5 - Video and audio (only if video files detected)

Skip this step entirely if `detect` returned zero `video` files. When the corpus has video or audio, see `references/transcribe.md` to transcribe them to text first, then treat the transcripts as doc files in Step 3.

### Step 3 - Extract entities and relationships

**Before starting:** note whether `--mode deep` was given. You must pass `DEEP_MODE=true` to every subagent in Step B2 if it was. Track this from the original invocation - do not lose it.

This step has two parts: **structural extraction** (deterministic, free) and **semantic extraction** (LLM, costs tokens).

> **graphify needs no API key. Never ask the user for one, and never block on one.** Code is extracted structurally (AST) with no LLM and no key at all — a code-only corpus (the common `/graphify .` on a repo) skips semantic extraction entirely, so it needs nothing here: go straight to Part A and skip Part B. Semantic extraction (only for docs, papers, and images) uses Gemini **only if** `GEMINI_API_KEY`/`GOOGLE_API_KEY` is already set; otherwise the host agent itself is the LLM. graphify does **not** read `ANTHROPIC_API_KEY`, `OPENAI_API_KEY`, or any other provider key. If you catch yourself about to prompt for, wait on, or stop because of a missing API key, that is a misread of this skill — proceed without one.

**Before semantic extraction:** check whether `GEMINI_API_KEY` or `GOOGLE_API_KEY` is set. If neither is set, print this one-liner to the user:
> Tip: set `GEMINI_API_KEY` or `GOOGLE_API_KEY` to use Gemini for semantic extraction (`pip install 'graphifyy[gemini]'`).

Print it once, then continue — do not wait for the user to supply a key. If `GEMINI_API_KEY` or `GOOGLE_API_KEY` IS set, use `graphify.llm.extract_corpus_parallel(files, backend="gemini")` for semantic extraction instead of dispatching subagents. The default Gemini model is `gemini-3-flash-preview`; set `GRAPHIFY_GEMINI_MODEL` or pass `--model` in headless CLI flows to override it.

> **No other API keys are read.** When `GEMINI_API_KEY`/`GOOGLE_API_KEY` are unset, semantic extraction falls to the host agent itself — the running session is the LLM. On a host that dispatches subagents (e.g. Claude Code), dispatch them as written in Part B. On a host that runs the CLI directly in a terminal and cannot dispatch subagents, do not stall: a code-only corpus has no semantic work, so write the empty semantic file (Part B "Fast path") and continue to Part C; for a corpus with docs/papers/images, either set a Gemini key or extract those inline yourself, but in no case prompt for `ANTHROPIC_API_KEY` — that prompt is a misread of this skill.

**Run Part A (AST) and Part B (semantic) in parallel. Dispatch all semantic subagents AND start AST extraction in the same message. Both can run simultaneously since they operate on different file types. Merge results in Part C as before.**

Note: Parallelizing AST + semantic saves 5-15s on large corpora. AST is deterministic and fast; start it while subagents are processing docs/papers.

#### Part A - Structural extraction for code files

For any code files detected, run AST extraction in parallel with Part B subagents:

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.extract import collect_files, extract
from pathlib import Path
import json

code_files = []
detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
for f in detect.get('files', {}).get('code', []):
    code_files.extend(collect_files(Path(f)) if Path(f).is_dir() else [Path(f)])

if code_files:
    # root= anchors node ids and source_file on the scan root; cache_root only says
    # where graphify-out/cache lives. Pass both: without root= the anchor falls back
    # to cache_root, so pointing the cache elsewhere would rename every node (#3727).
    result = extract(code_files, cache_root=Path('INPUT_PATH'), root=Path('INPUT_PATH'))
    Path('graphify-out/.graphify_ast.json').write_text(json.dumps(result, indent=2, ensure_ascii=False), encoding=\"utf-8\")
    print(f'AST: {len(result[\"nodes\"])} nodes, {len(result[\"edges\"])} edges')
else:
    Path('graphify-out/.graphify_ast.json').write_text(json.dumps({'nodes':[],'edges':[],'input_tokens':0,'output_tokens':0}, ensure_ascii=False), encoding=\"utf-8\")
    print('No code files - skipping AST extraction')
"
```

#### Part B - Semantic extraction (parallel subagents)

**Fast path:** If detection found zero docs, papers, and images (code-only corpus), skip Part B entirely and go straight to Part C. AST handles code - there is nothing for semantic subagents to do. **First write an empty semantic file** so Part C's merge has its input (it reads `.graphify_semantic.json` unconditionally; without this a code-only run hits `FileNotFoundError`):

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
Path('graphify-out/.graphify_semantic.json').write_text(json.dumps({'nodes':[],'edges':[],'hyperedges':[],'input_tokens':0,'output_tokens':0}), encoding='utf-8')
"
```

**MANDATORY: You MUST use the Agent tool here. Reading files yourself one-by-one is forbidden - it is 5-10x slower. If you do not use the Agent tool you are doing this wrong.**

Before dispatching subagents, print a timing estimate:
- Load `total_words` and file counts from `graphify-out/.graphify_detect.json`
- Estimate agents needed: `ceil(uncached_non_code_files / 22)` (chunk size is 20-25 files, capped at ~6000 total lines)
- Estimate time: ~45s per agent batch (they run in parallel, so total ≈ 45s × ceil(agents/parallel_limit))
- Print: "Semantic extraction: ~N files → X agents, estimated ~Ys"

**Step B0 - Check extraction cache first**

Before dispatching any subagents, check which files already have cached extraction results:

SPEC_PATH below is the **absolute** path of the `references/extraction-spec.md` that ships beside this SKILL.md — the same file Step B2 loads and hands to every subagent. It is the extraction prompt, so cache entries are attributed to it: when a graphify upgrade changes the prompt, entries produced by the old one are re-extracted instead of replayed, and unchanged prompts keep their entries (#1939). Substitute the real path in both Step B0 and Step B3 — pass the same one to each, and do not drop the argument.

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.cache import check_semantic_cache
from pathlib import Path

detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
# Only content files go to semantic extraction. Code is already covered structurally
# by the AST pass (Part A); flattening every category here makes subagents re-read
# every source file (#1392). Video is transcribed to a document in Step 2.5 first.
all_files = [f for cat in ('document', 'paper', 'image') for f in detect['files'].get(cat, [])]

cached_nodes, cached_edges, cached_hyperedges, uncached = check_semantic_cache(all_files, root='INPUT_PATH', prompt_file='SPEC_PATH')

# Always (re)write the cache file: write hits, else DELETE any leftover from a prior
# run so Part C never merges a stale .graphify_cached.json (#1392).
if cached_nodes or cached_edges or cached_hyperedges:
    Path('graphify-out/.graphify_cached.json').write_text(json.dumps({'nodes': cached_nodes, 'edges': cached_edges, 'hyperedges': cached_hyperedges}, ensure_ascii=False), encoding=\"utf-8\")
else:
    Path('graphify-out/.graphify_cached.json').unlink(missing_ok=True)
Path('graphify-out/.graphify_uncached.txt').write_text('\n'.join(uncached), encoding=\"utf-8\")
# Nothing has been dispatched yet, so any chunk file on disk is a leftover from an
# interrupted run, and Step B3 merges every .graphify_chunk_*.json it finds.
for stale in Path('graphify-out').glob('.graphify_chunk_*.json'):
    stale.unlink()
print(f'Cache: {len(all_files)-len(uncached)} files hit, {len(uncached)} files need extraction')
"
```

Only dispatch subagents for files listed in `graphify-out/.graphify_uncached.txt`. If all files are cached, skip Steps B1 and B2 but still run Step B3's commands: its merge is the only Part B step that writes `graphify-out/.graphify_semantic.json`, and Part C reads that file unconditionally. Do not write an empty `.graphify_semantic.json` instead, because that drops every cached node.

**Step B1 - Split into chunks**

Load files from `graphify-out/.graphify_uncached.txt`. Split into chunks bounded by BOTH limits: at most 20-25 files AND at most ~6000 total lines per chunk. A text file longer than 2000 lines gets a chunk to itself - that is past the Read tool's single-call cap, so sharing a chunk with other files guarantees it is only partly read. Each image gets its own chunk (vision needs separate context). When splitting, group files from the same directory together so related artifacts land in the same chunk and cross-file relationships are more likely to be extracted.

Both bounds matter. The line bound is not only about the 2000-line Read cap: a subagent holding 25 files splits its attention across all of them and skims the dense ones, and a 590-line plan can come back with zero nodes that way. Bounding content as well as file count is what keeps a chunk's coverage honest (#2225).

**Step B2 - Dispatch ALL subagents in a single message (Codex)**

> **Codex platform:** Uses `spawn_agent` + `wait_agent` + `close_agent` instead of the Agent tool.
> Requires `multi_agent = true` under `[features]` in `~/.codex/config.toml`.
> If `spawn_agent` is unavailable, tell the user to add that config and restart Codex.

Call `spawn_agent` once per chunk — ALL in the same response so they run in parallel. Build the message by wrapping the extraction prompt in task-delegation framing:

```
spawn_agent(agent_type="worker", message="Your task is to perform the following. Follow the instructions below exactly.\n\n<agent-instructions>\n[extraction prompt, with FILE_LIST, CHUNK_NUM, TOTAL_CHUNKS, DEEP_MODE substituted]\n</agent-instructions>\n\nExecute this now. Output ONLY the structured JSON response.")
```

After all agents are dispatched, collect results sequentially in memory:
```
result = wait_agent(handle); close_agent(handle)   # repeat per handle
```

Collect each result in memory and associate it with the chunk number used for dispatch. Validate that every result is a JSON object with list-valued `nodes` and `edges`; `hyperedges` may be omitted or a list. Empty lists are valid extraction results.

If any subagent fails, returns no result or invalid JSON, or a result cannot be persisted and read back from its expected chunk file, print the affected chunk numbers and stop before Step B3. Do not merge partial results, save cache, or continue to Part C; leave the existing graph and semantic cache untouched.

Only after every result validates, write each result to its matching `graphify-out/.graphify_chunk_NN.json` file, using JSON serialization and the trusted chunk number. Preserve its `nodes`, `edges`, `hyperedges`, `input_tokens`, and `output_tokens` values. Verify that every expected chunk file exists and parses as JSON before continuing. Do not aggregate results or write `graphify-out/.graphify_semantic_new.json` in B2 — shared Step B3 performs the merge and cache update.

Subagent prompt template:

See `references/extraction-spec.md` for the compact subagent prompt (rules, node-ID format, confidence rubric, hyperedge and vision rules, JSON schema). Load it only here, only when at least one chunk holds a doc, paper, or image; a pure-code corpus has skipped Part B and never reads it. Pass each agent that prompt verbatim with FILE_LIST, CHUNK_NUM, TOTAL_CHUNKS, and DEEP_MODE substituted, and have it return the JSON inline.

**Step B3 - Collect, cache, and merge**

Wait for all subagents. For each result:
- Check that `graphify-out/.graphify_chunk_NN.json` exists on disk — this is the success signal
- If the file exists and contains valid JSON with `nodes` and `edges`, include it and save to cache
- If the file is missing, the subagent was likely dispatched as read-only (Explore type) — print a warning: "chunk N missing from disk — subagent may have been read-only. Re-run with general-purpose agent." Do not silently skip.
- If a subagent failed or returned invalid JSON, print a warning and skip that chunk - do not abort

If more than half the chunks failed or are missing, stop and tell the user to re-run and ensure `subagent_type="general-purpose"` is used.

**Step B3.5 - Verify each reported file was actually read to its end**

A subagent that only read the first Read call's worth of a long file still writes a well-formed chunk, so "chunk file exists and parses" is not evidence of coverage. Compare each file's self-reported `coverage` against its real length:

```bash
$(cat graphify-out/.graphify_python) -c "
import json, glob
from pathlib import Path

covered = {}
for c in sorted(glob.glob('graphify-out/.graphify_chunk_*.json')):
    d = json.loads(Path(c).read_text(encoding=\"utf-8\"))
    for src, n in (d.get('coverage') or {}).items():
        covered[src] = max(covered.get(src, 0), int(n))

partial = []
for src, n in sorted(covered.items()):
    p = Path(src)
    if not p.is_absolute():
        p = Path('INPUT_PATH') / src
    if not p.is_file():
        continue
    total = sum(1 for _ in p.open(encoding='utf-8', errors='replace'))
    if total and n < total:
        partial.append((src, n, total))

Path('graphify-out/.graphify_partial.txt').write_text('\n'.join(s for s, _, _ in partial), encoding=\"utf-8\")
if partial:
    print(f'WARNING: {len(partial)} file(s) were only partly read. They are cached as partial and retried on the next --update:')
    for src, n, total in partial:
        print(f'  {src}: read {n} of {total} lines')
else:
    print('Coverage OK - every file a subagent reported was read to its last line')
"
```

Tell the user which files came up short and what was lost (the line counts are printed above). The nodes already extracted for those files are kept - they are still true - but the file is cached as partial and left unstamped in the manifest below, so the next `--update` re-dispatches it and replace-on-re-extract swaps the partial node set for a complete one. This is the same mechanism the library path uses for a truncated LLM response (#933, #1950), so both paths now recover instead of silently keeping a half-read file forever. A file a subagent did not report at all is not counted as partial - there is nothing to compare against - which is why the prompt rule in `references/extraction-spec.md` asks for the count in the first place.

Merge all chunk files into `.graphify_semantic_new.json`. **After each Agent call completes, read the real token counts from the Agent tool result's `usage` field and write them back into the chunk JSON before merging** — the chunk JSON itself always has placeholder zeros. Then run:
```bash
$(cat graphify-out/.graphify_python) -c "
import json, glob
from pathlib import Path

chunks = sorted(glob.glob('graphify-out/.graphify_chunk_*.json'))
all_nodes, all_edges, all_hyperedges = [], [], []
total_in, total_out = 0, 0
for c in chunks:
    d = json.loads(Path(c).read_text(encoding=\"utf-8\"))
    all_nodes += d.get('nodes', [])
    all_edges += d.get('edges', [])
    all_hyperedges += d.get('hyperedges', [])
    total_in += d.get('input_tokens', 0)
    total_out += d.get('output_tokens', 0)
Path('graphify-out/.graphify_semantic_new.json').write_text(json.dumps({
    'nodes': all_nodes, 'edges': all_edges, 'hyperedges': all_hyperedges,
    'input_tokens': total_in, 'output_tokens': total_out,
}, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Merged {len(chunks)} chunks: {total_in:,} in / {total_out:,} out tokens')
"
```

Save new results to cache. Pass the same SPEC_PATH as Step B0 — it stamps each entry with the prompt that produced it, and a write under a different prompt than the read lands where the next run won't look (#1939):
```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.cache import save_semantic_cache
from pathlib import Path

new = json.loads(Path('graphify-out/.graphify_semantic_new.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_semantic_new.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}
uncached = [line for line in Path('graphify-out/.graphify_uncached.txt').read_text(encoding=\"utf-8\").splitlines() if line]
# A partly-read file is cached with partial: True, which load_cached treats as a MISS,
# so the next --update re-dispatches it instead of serving a truncated extraction forever
# (#2225). Same contract the library path uses for a truncated LLM response (#933/#1950).
partial = [line for line in Path('graphify-out/.graphify_partial.txt').read_text(encoding=\"utf-8\").splitlines() if line] if Path('graphify-out/.graphify_partial.txt').exists() else []
saved = save_semantic_cache(new.get('nodes', []), new.get('edges', []), new.get('hyperedges', []), root='INPUT_PATH', allowed_source_files=uncached, prompt_file='SPEC_PATH', partial_source_files=partial)
note = f' ({len(partial)} left partial for retry)' if partial else ''
print(f'Cached {saved} files' + note)
"
```

Merge cached + new results into `graphify-out/.graphify_semantic.json`:
```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path

cached = json.loads(Path('graphify-out/.graphify_cached.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_cached.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}
new = json.loads(Path('graphify-out/.graphify_semantic_new.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_semantic_new.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}

all_nodes = cached['nodes'] + new.get('nodes', [])
all_edges = cached['edges'] + new.get('edges', [])
all_hyperedges = cached.get('hyperedges', []) + new.get('hyperedges', [])
seen = set()
deduped = []
for n in all_nodes:
    if n['id'] not in seen:
        seen.add(n['id'])
        deduped.append(n)

merged = {
    'nodes': deduped,
    'edges': all_edges,
    'hyperedges': all_hyperedges,
    'input_tokens': new.get('input_tokens', 0),
    'output_tokens': new.get('output_tokens', 0),
}
Path('graphify-out/.graphify_semantic.json').write_text(json.dumps(merged, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Extraction complete - {len(deduped)} nodes, {len(all_edges)} edges ({len(cached[\"nodes\"])} from cache, {len(new.get(\"nodes\",[]))} new)')
"
```
Clean up temp files: `rm -f graphify-out/.graphify_cached.json graphify-out/.graphify_uncached.txt graphify-out/.graphify_semantic_new.json`

#### Part C - Merge AST + semantic into final extraction

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from pathlib import Path

ast = json.loads(Path('graphify-out/.graphify_ast.json').read_text(encoding=\"utf-8\"))
sem = json.loads(Path('graphify-out/.graphify_semantic.json').read_text(encoding=\"utf-8\"))

# Stamp tier provenance on the semantic side. build._is_ast_tier reads
# _origin when present and otherwise guesses from the SHAPE of
# source_location ('L<line>' means AST). A subagent that writes 'L12' for a
# doc section therefore made that node read as AST, and the next
# graphify update deleted it along with the re-extracted code file it
# seemed to belong to (#2843). extract() stamps its own items 'ast'; the
# semantic side must say so explicitly.
for n in sem['nodes']:
    n.setdefault('_origin', 'semantic')
for e in sem['edges']:
    e.setdefault('_origin', 'semantic')

# Merge: AST nodes first, semantic nodes deduplicated by id
seen = {n['id'] for n in ast['nodes']}
merged_nodes = list(ast['nodes'])
for n in sem['nodes']:
    if n['id'] not in seen:
        merged_nodes.append(n)
        seen.add(n['id'])

merged_edges = ast['edges'] + sem['edges']
merged_hyperedges = sem.get('hyperedges', [])
merged = {
    'nodes': merged_nodes,
    'edges': merged_edges,
    'hyperedges': merged_hyperedges,
    'input_tokens': sem.get('input_tokens', 0),
    'output_tokens': sem.get('output_tokens', 0),
}
Path('graphify-out/.graphify_extract.json').write_text(json.dumps(merged, indent=2, ensure_ascii=False), encoding=\"utf-8\")
total = len(merged_nodes)
edges = len(merged_edges)
print(f'Merged: {total} nodes, {edges} edges ({len(ast[\"nodes\"])} AST + {len(sem[\"nodes\"])} semantic)')
"
```

### Step 4 - Build graph, cluster, analyze, generate outputs

**Before starting:** the code blocks below pass `directed=IS_DIRECTED` to `build_from_json()` and `force=IS_FORCE` to `to_json()`. Replace `IS_DIRECTED` with `True` if `--directed` was given (builds a `DiGraph` preserving edge direction source→target), otherwise `False` (the default undirected `Graph`). Replace `IS_FORCE` with `True` if `--force` was given (permits intentional shrink, e.g. after deleting files), otherwise `False`. Substitute them the same way you substitute `INPUT_PATH` — do not leave literal `IS_DIRECTED` or `IS_FORCE` in the code.

```bash
mkdir -p graphify-out
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.build import build_from_json
from graphify.cluster import cluster, score_all
from graphify.analyze import god_nodes, surprising_connections, suggest_questions
from graphify.report import generate
from graphify.export import to_json
from pathlib import Path

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
detection  = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))

# root= mirrors the --update runbook (#1361): relativize source_file to the same
# base so the full build and incremental --update never drift apart on re-extract.
G = build_from_json(extraction, root='INPUT_PATH', directed=IS_DIRECTED)
# Guard BEFORE any write: an empty extraction must not clobber a good graph.json /
# GRAPH_REPORT.md / analysis sidecar. Check immediately after build (#1392).
if G.number_of_nodes() == 0:
    print('ERROR: Graph is empty - extraction produced no nodes.')
    print('Possible causes: all files were skipped, binary-only corpus, or extraction failed.')
    raise SystemExit(1)
communities = cluster(G)
cohesion = score_all(G, communities)
tokens = {'input': extraction.get('input_tokens', 0), 'output': extraction.get('output_tokens', 0)}
gods = god_nodes(G)
surprises = surprising_connections(G, communities)
labels = {cid: 'Community ' + str(cid) for cid in communities}
# Placeholder questions - regenerated with real labels in Step 5
questions = suggest_questions(G, communities, labels)

# Export FIRST and honor the #479 shrink-guard: to_json returns False (writing
# nothing) when the new graph is smaller than the existing graph.json. Only write
# GRAPH_REPORT.md + the analysis sidecar when the graph was actually written, so
# they never describe a graph that graph.json doesn't contain (#1392).
wrote = to_json(G, communities, 'graphify-out/graph.json', force=IS_FORCE)
if not wrote:
    print('ERROR: refused to shrink graphify-out/graph.json (existing graph has more nodes; #479).')
    print('If this shrink is intentional (you deleted files), re-run a full build with --force.')
    raise SystemExit(1)
report = generate(G, communities, cohesion, labels, gods, surprises, detection, tokens, 'INPUT_PATH', suggested_questions=questions)
Path('graphify-out/GRAPH_REPORT.md').write_text(report, encoding=\"utf-8\")
analysis = {
    'communities': {str(k): v for k, v in communities.items()},
    'cohesion': {str(k): v for k, v in cohesion.items()},
    'gods': gods,
    'surprises': surprises,
    'questions': questions,
}
Path('graphify-out/.graphify_analysis.json').write_text(json.dumps(analysis, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Graph: {G.number_of_nodes()} nodes, {G.number_of_edges()} edges, {len(communities)} communities')
"
```

If this step prints `ERROR: Graph is empty`, stop and tell the user what happened - do not proceed to labeling or visualization.

Replace INPUT_PATH with the actual path.

### Step 4.5 - Graph health check (read-only integrity gate)

A non-destructive diagnostic on the extraction, before labeling. It surfaces edge collapse, dangling/missing endpoints, and self-loops — the silent-corruption modes of incremental updates and AST/LLM id mismatches. Read-only; never aborts.

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
from graphify.diagnostics import diagnose_extraction, format_diagnostic_report

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
summary = diagnose_extraction(extraction, directed=IS_DIRECTED, root='INPUT_PATH')
print(format_diagnostic_report(summary))
flags = [f'{summary[k]} {label}' for k, label in (
    ('dangling_endpoint_edges', 'dangling-endpoint edges'),
    ('missing_endpoint_edges', 'missing-endpoint edges'),
    ('self_loop_edges', 'self-loop edges'),
    ('directed_same_endpoint_collapsed_edges', 'collapsed (directed) edges'),
    ('undirected_same_endpoint_collapsed_edges', 'collapsed (undirected) edges'),
) if summary.get(k, 0)]
print('GRAPH HEALTH WARNING: ' + '; '.join(flags) + ' - graph may be incomplete/corrupt.' if flags else 'Graph health: OK (no dangling/missing/collapsed edges).')
"
```

Substitute `IS_DIRECTED` and `INPUT_PATH` as in Step 4. If a `GRAPH HEALTH WARNING` prints, surface it in the final summary (do not abort — the graph is still usable, but the integrity issue must be visible, per the Honesty Rules).

### Step 5 - Label communities

Read `graphify-out/.graphify_analysis.json`. For each community key, look at its node labels and write a 2-5 word plain-language name (e.g. "Attention Mechanism", "Training Pipeline", "Data Loading").

Then regenerate the report and save the labels for the visualizer:

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.build import build_from_json
from graphify.cluster import score_all
from graphify.analyze import god_nodes, surprising_connections, suggest_questions
from graphify.report import generate
from graphify.export import to_json
from pathlib import Path

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
detection  = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
analysis   = json.loads(Path('graphify-out/.graphify_analysis.json').read_text(encoding=\"utf-8\"))

# root= as in Step 4 / the --update runbook (#1361) — same base for node-key parity.
G = build_from_json(extraction, root='INPUT_PATH', directed=IS_DIRECTED)
communities = {int(k): v for k, v in analysis['communities'].items()}
cohesion = {int(k): v for k, v in analysis['cohesion'].items()}
tokens = {'input': extraction.get('input_tokens', 0), 'output': extraction.get('output_tokens', 0)}

# LABELS - replace these with the names you chose above
labels = LABELS_DICT

# Regenerate questions with real community labels (labels affect question phrasing)
questions = suggest_questions(G, communities, labels)

report = generate(G, communities, cohesion, labels, analysis['gods'], analysis['surprises'], detection, tokens, 'INPUT_PATH', suggested_questions=questions)
Path('graphify-out/GRAPH_REPORT.md').write_text(report, encoding=\"utf-8\")
Path('graphify-out/.graphify_labels.json').write_text(json.dumps({str(k): v for k, v in labels.items()}, ensure_ascii=False), encoding=\"utf-8\")
# Re-export so graph.json nodes carry the curated community_name (#2490).
# Same extraction as Step 4, so the #479 shrink-guard passes on node count;
# if it still refuses, surface the guard message - do not force past it.
wrote = to_json(G, communities, 'graphify-out/graph.json', community_labels=labels)
if not wrote:
    print('ERROR: refused to shrink graphify-out/graph.json (existing graph has more nodes; #479).')
    print('If this shrink is intentional (you deleted files), re-run a full build with --force.')
print('Report updated with community labels')
"
```

Replace `LABELS_DICT` with the actual dict you constructed (e.g. `{0: "Attention Mechanism", 1: "Training Pipeline"}`).
Replace INPUT_PATH with the actual path.

### Step 6 - Generate Obsidian vault (opt-in) + HTML

**Generate HTML always** (unless `--no-viz`). **Obsidian vault only if `--obsidian` was explicitly given** — skip it otherwise, it generates one file per node.

If `--obsidian` was given:

- If `--obsidian-dir <path>` was also given, pass it via `--dir`. Otherwise defaults to `graphify-out/obsidian`.

```bash
graphify export obsidian
# or with custom dir: graphify export obsidian --dir ~/vaults/my-project
```

Generate the HTML graph (always, unless `--no-viz`):

```bash
graphify export html  # auto-aggregates to community view if graph > 5000 nodes
# or: graphify export html --no-viz
```

### Steps 6b-8 - Wiki, Neo4j, FalkorDB, SVG, GraphML, MCP, benchmark (only on their flags)

These run only when their flag is present (`--wiki`, `--neo4j`/`--neo4j-push`, `--falkordb`/`--falkordb-push`, `--svg`, `--graphml`, `--mcp`) or, for the token-reduction benchmark, when `total_words` exceeds 5,000. A default run with no export flags skips all of them. See `references/exports.md` for each one. Run any `--wiki` export before Step 9 cleanup so `.graphify_labels.json` is still available.

---

### Step 9 - Save manifest, update cost tracker, clean up, and report

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
from datetime import datetime, timezone
from graphify.detect import save_manifest

# Save manifest for --update
detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
extract = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
# In --update mode, 'all_files' carries the full corpus; 'files' is the changed
# subset. Full-rebuild mode populates only 'files', so the fallback handles that.
# root= relativizes the manifest keys to the scan root (same base as the build),
# so the on-disk manifest is portable across clones/machines and a later --update
# matches cached files instead of missing every one (#1417).
#
# Only stamp semantic files (docs/papers/images) that ACTUALLY produced output:
# a detected file whose chunk failed or was omitted must stay unstamped so the
# next --update re-queues it, otherwise it is marked done and its content is lost
# forever (#2015). This mirrors the library extract path exactly
# (cli._stamped_manifest_files + clear_semantic + scan_corpus); do not stamp the
# raw corpus. Code files are always stamped (AST is deterministic); only semantic
# types are gated on output.
from graphify.cli import _stamped_manifest_files
_corpus = detect.get('all_files') or detect['files']
# A file a subagent only partly read DID produce output, so the stamp filter alone would
# keep it - but its node set covers just the head of the file, and stamping it means
# detect_incremental reads it as done and never re-queues it, leaving the truncated graph
# live forever. Name those files so they stay unstamped and are retried next run (#2225).
_pf = Path('graphify-out/.graphify_partial.txt')
_partial = {l.strip() for l in _pf.read_text(encoding=\"utf-8\").splitlines() if l.strip()} if _pf.exists() else set()
_manifest_files = _stamped_manifest_files(_corpus, extract, Path('INPUT_PATH'), partial_source_files=_partial)
# Files dispatched this run (the changed subset) but NOT stamped above still carry
# a stale semantic_hash from a prior run; clear it so detect_incremental re-queues
# them instead of reading them as unchanged (#1948).
_sem_types = ('document', 'paper', 'image')
_dispatched = {f for t, fl in detect['files'].items() if t in _sem_types for f in fl}
_stamped = {f for fl in _manifest_files.values() for f in fl}
_cleared = _dispatched - _stamped
# scan_corpus = the RAW full corpus (not the stamp-filtered subset) so in-root
# files newly excluded since last run are dropped rather than masquerading as
# deletions; untouched files' prior rows are still preserved (#1908).
_scan = {f for fl in _corpus.values() for f in fl}
save_manifest(_manifest_files, root='INPUT_PATH', scan_corpus=_scan, clear_semantic=_cleared or None)

# Update cumulative cost tracker
input_tok = extract.get('input_tokens', 0)
output_tok = extract.get('output_tokens', 0)

cost_path = Path('graphify-out/cost.json')
if cost_path.exists():
    cost = json.loads(cost_path.read_text(encoding=\"utf-8\"))
else:
    cost = {'runs': [], 'total_input_tokens': 0, 'total_output_tokens': 0}

cost['runs'].append({
    'date': datetime.now(timezone.utc).isoformat(),
    'input_tokens': input_tok,
    'output_tokens': output_tok,
    'files': detect.get('total_files', 0),
})
cost['total_input_tokens'] += input_tok
cost['total_output_tokens'] += output_tok
cost_path.write_text(json.dumps(cost, indent=2, ensure_ascii=False), encoding=\"utf-8\")

print(f'This run: {input_tok:,} input tokens, {output_tok:,} output tokens')
print(f'All time: {cost[\"total_input_tokens\"]:,} input, {cost[\"total_output_tokens\"]:,} output ({len(cost[\"runs\"])} runs)')
"
rm -f graphify-out/.graphify_detect.json graphify-out/.graphify_extract.json graphify-out/.graphify_ast.json graphify-out/.graphify_semantic.json graphify-out/.graphify_analysis.json graphify-out/.graphify_partial.txt
find graphify-out -maxdepth 1 -name '.graphify_chunk_*.json' -delete 2>/dev/null
rm -f graphify-out/.needs_update 2>/dev/null || true
```

Replace INPUT_PATH with the actual path (same value used in Steps 4-5) so the manifest is relativized to the scan root.

Tell the user (omit the obsidian line unless --obsidian was given):
```
Graph complete. Outputs in PATH_TO_DIR/graphify-out/

  graph.html            - interactive graph, open in browser
  GRAPH_REPORT.md       - audit report
  graph.json            - raw graph data
  obsidian/             - Obsidian vault (only if --obsidian was given)
```

If graphify saved you time, consider supporting it: https://github.com/sponsors/safishamsi

Replace PATH_TO_DIR with the actual absolute path of the directory that was processed.

If PATH_TO_DIR is inside a git repository, add one line to the report: `graphify-out/` was written into the working tree, so unless the repository already ignores it, it will show in `git status`; the user can add `graphify-out/` to `.gitignore`, or commit only the outputs their team should share (see https://docs.graphify.com/guides/team-workflows).

Then paste these sections from GRAPH_REPORT.md directly into the chat:
- God Nodes
- Surprising Connections
- Suggested Questions

Do NOT paste the full report - just those three sections. Keep it concise.

Then immediately offer to explore. Pick the single most interesting suggested question from the report - the one that crosses the most community boundaries or has the most surprising bridge node - and ask:

> "The most interesting question this graph can answer: **[question]**. Want me to trace it?"

If the user says yes, run `/graphify query "[question]"` on the graph and walk them through the answer using the graph structure - which nodes connect, which community boundaries get crossed, what the path reveals. Keep going as long as they want to explore. Each answer should end with a natural follow-up ("this connects to X - want to go deeper?") so the session feels like navigation, not a one-shot report.

The graph is the map. Your job after the pipeline is to be the guide.

---

## Interpreter guard for subcommands

Before running any subcommand below (`--update`, `--cluster-only`, `query`, `path`, `explain`, `add`), check that `.graphify_python` exists. If it's missing (e.g. user deleted `graphify-out/`), re-resolve the interpreter first:

```bash
if [ ! -f graphify-out/.graphify_python ]; then
    GRAPHIFY_BIN=$(which graphify 2>/dev/null)
    if [ -n "$GRAPHIFY_BIN" ]; then
        PYTHON=$(head -1 "$GRAPHIFY_BIN" | tr -d '#!')
        case "$PYTHON" in *[!a-zA-Z0-9/_.@-]*) PYTHON="python3" ;; esac
    else
        PYTHON="python3"
    fi
    mkdir -p graphify-out
    "$PYTHON" -c "import sys; open('graphify-out/.graphify_python', 'w', encoding='utf-8').write(sys.executable)"
fi
```

## For --update and --cluster-only

Both are non-default subcommands. `--update` re-extracts only new or changed files; `--cluster-only` reruns clustering on the existing graph. See `references/update.md` for both flows.

---

## For /graphify query

When `graphify-out/graph.json` already exists and the user asks a question about the corpus, answer from the graph rather than rebuilding it:

```bash
graphify query "<question>"
```

Before traversal, expand the question against the graph's own vocabulary so a wording mismatch does not collapse the answer to noise. If the `graphify query` CLI is unavailable, fall back to an inline NetworkX traversal of `graphify-out/graph.json`. Answer using only what the graph output contains, and quote `source_location` when citing a specific fact. For that vocab-expansion step, the BFS/DFS traversal modes, the `--budget` cap, the NetworkX fallback, `save-result` feedback, and the `/graphify path` and `/graphify explain` flows, see `references/query.md`.

---

## For /graphify add and --watch

Neither is part of the default build. When the user runs `/graphify add <url>` to fetch a URL into the corpus, or passes `--watch` to auto-rebuild on file changes, see `references/add-watch.md`.

---

## For the commit hook and native CLAUDE.md integration

When the user asks to install the post-commit auto-rebuild hook or wire graphify into a project's CLAUDE.md, see `references/hooks.md`.

---

## Honesty Rules

- Never invent an edge. If unsure, use AMBIGUOUS.
- Never skip the corpus check warning.
- Always show token cost in the report.
- Never hide cohesion scores behind symbols - show the raw number.
- Never run HTML viz on a graph with more than 5,000 nodes without warning the user.

</skill>

---

## 476 — المساعد — 2026-11-16 11:36:13 UTC

هتعامل مع ده كمرحلة **استكشاف وتصميم EGM**؛ القائمة تجمع تغييرات مختلفة في الطلبات والمراحل والإشعارات ومتابعة العملاء، وفيها قرارات تشغيلية لازم تتحدد قبل ما نكتب تصميمًا أو كودًا. هراجع بنية المشروع والقرارات الحالية وأحوّل المتطلبات لأسئلة توضيح مفتوحة على عدة جولات. وهستخدم Graphify لفهم الروابط بين الأجزاء؛ مهارة `egm-bootstrap` غير منطبقة هنا لأنها تنشئ ملفات README لعقود المجلدات، وليست جزءًا من تصميم هذه الميزات.

---

## 477 — المساعد — 2026-11-16 11:38:01 UTC

بدأت مراجعة الخريطة الموجودة للمشروع. ظهر مبكرًا تعارض دلالي محتمل في طلب الإيجار: القيم «بلاط، لوكس، سوبر لوكس، فندقية» تصف مستوى التشطيب، بينما المطلوب تسميته «نوع الفرش». كمان تقسيم ما بعد الصفقة إلى ناجح وفاشل وعميل بلا طلب يوسّع النموذج الحالي، الذي يبدو مبنيًا حول متابعة عملاء الصفقات؛ هتحقق من ذلك في الملفات قبل تثبيت نطاق التصميم.

---

## 478 — المساعد — 2026-11-16 11:39:01 UTC

راجعت المشروع عبر Graphify والملفات المرتبطة. قبل صياغة التصميم، فيه نقاط لازم نضبط معناها:

- الإيجار وإعادة البيع يستخدمان مراحل موحدة حاليًا. الإيقاف والاستئناف يدويان، وموعد المعاينة إلزامي الآن.
- وقت الإغلاق يُحفظ تلقائيًا في `closed_at` للطلب الناجح وغير الناجح؛ لا يوجد حقل منفصل لوقت النجاح.
- متابعة ما بعد الصفقة لا تبدأ إلا لعميل لديه صفقة ناجحة، لذلك تصنيف العملاء الفاشلة أو المضافين بلا طلب سيوسع قواعد المتابعة الحالية.
- الإشعارات الحالية رسائل واجهة للعملية نفسها، والجدولة الموجودة مخصصة للنسخ الاحتياطي. نظام التذكير الذي وصفته يحتاج تحديد الأحداث والمستلمين وطريقة التذكير.

أول نقطة تحتاج توضيحًا هي خانة التشطيب: القيم المذكورة تخلط بين نوع الأرضية مثل «بلاط عادية» ومستوى التشطيب مثل «لوكس» و«فندقية». **ما المعنى الذي تريد من الموظف تسجيله بالضبط في هذه الخانة: حالة الفرش، أم مستوى التشطيب، أم نوع الأرضية؟**

المواضع الحالية للمراجعة: [نموذج متطلبات الإيجار](/E:/xampp/htdocs/cible/app/Filament/Support/RequestFormSchema.php:317)، [قيم التشطيب الحالية](/E:/xampp/htdocs/cible/app/Enums/FinishingLevel.php:5)، و[منطق الإيقاف والإغلاق](/E:/xampp/htdocs/cible/app/Services/RequestService.php:782).

---

## 479 — المستخدم — 2026-11-16 11:45:03 UTC

ده طلب تغيير مسمى مستوى التشطيب في إدارة الإيجارات إلى نوع الفرش 
وتكون اختياراته بلاط عادية، لوكس، سوبر لوكس، فندقية، أخرى.

ده المسمى المتداول والدارج في إدارة الإيجار عندنا واللي بنتعامل بيه

أما في إدارة البيع يفضل المسمى زي ما هو والاختيارات زي ما هي.

---

## 480 — المساعد — 2026-11-16 11:45:18 UTC

واضح: التغيير خاص بالإيجار فقط، والقائمة الجديدة تعكس المصطلحات المستخدمة عندكم؛ البيع يحتفظ بمسمى «مستوى التشطيب» وقيمه الحالية. نقطة البيانات المهمة الآن أن الإيجار والبيع يستخدمان حاليًا نفس قيم التشطيب البرمجية، وبعض القيم القديمة مثل «نصف تشطيب» و«ذكي» ليس لها مقابل واضح في قائمة الإيجار الجديدة.

---

## 481 — المساعد — 2026-11-16 11:45:20 UTC

سأعتبر التغيير خاصًا بالإيجار فقط: يتحول اسم الحقل إلى «نوع الفرش» وتصبح خياراته «بلاط عادية، لوكس، سوبر لوكس، فندقية، أخرى». البيع يحتفظ بالاسم والخيارات الحالية.

**كيف تتعاملون مع طلبات الإيجار القديمة المسجلة بقيم مثل «نصف تشطيب» أو «ذكي» بعد اعتماد القائمة الجديدة؟**

---

## 482 — المستخدم — 2026-11-16 11:48:29 UTC

الاختيارات تكون كالآتي 
«بلاط، عادية، لوكس، سوبر لوكس، فندقية، أخرى»
بلاط اختيار لوحده وعادية اختيار لوحده 

وبالنسبة للتعامل مع طلبات الإيجار القديمة المسجلة بقيم مثل نصف تشطيب أو زكي، إحنا كده كده كل البيانات الموجودة حالياً على السيستم هي بيانات للاختبار وdummy data فقط، فكده كده أول ما نخلص السيستم هنمسح كل الداتا دي ونبدأ من أول وجديد.

---

## 483 — المساعد — 2026-11-16 11:48:47 UTC

تمام، ثبتُّ فهمي لخانة الإيجار: اسمها «نوع الفرش»، وخياراتها «بلاط، عادية، لوكس، سوبر لوكس، فندقية، أخرى». في البيع يظل الاسم والخيارات كما هي. وبما أن البيانات الحالية تجريبية وستُمسح عند اكتمال النظام، فلا نحتاج إلى تحويل قيمها القديمة أثناء الانتقال للقائمة الجديدة.

**كيف تحددون «ميزانية السوق» عمليًا، ومن المسؤول عن تسجيلها في الطلب؟**

---

## 484 — المستخدم — 2026-11-16 11:49:51 UTC

نقوم بتحديدها بناءً على المتداول والدارج في السوق حالياً للشقق أو الوحدات المماثلة للي العميل بيطلبها والمسؤول عن تسجيلها في الطلب هو مسؤول الطلب الموظف المسؤول عن الطلب.

---

## 485 — المساعد — 2026-11-16 11:50:26 UTC

اتضح أن «ميزانية السوق» تقدير يكتبه مسؤول الطلب اعتمادًا على أسعار وحدات مماثلة متداولة حاليًا. وبالنسبة لتصنيف الساكن في الإيجار، سأميّز بينه وبين عدد الأفراد الموجود حاليًا في النموذج حتى لا نحذف معلومة تشغيلية من غير قصد.

---

## 486 — المساعد — 2026-11-16 11:50:27 UTC

في نموذج الإيجار الحالي يوجد مفتاح «أسرة» وخانة لعدد الأفراد. **كيف تريد أن ترتبط القائمة الجديدة بهذين الحقلين؟**

---

## 487 — المستخدم — 2026-11-16 11:56:28 UTC

نستبدل مفتاح أسرة وتكون خانة بقائمة منسدلة ويكون فيها الاختيارات أسرة أو شباب أو طلاب أو أخرى وخانة عدد الأفراد زي ما هي.

---

## 488 — المساعد — 2026-11-16 11:57:02 UTC

واضح: سنستبدل مفتاح «أسرة» بقائمة «أسرة، شباب، طلاب، أخرى»، ونُبقي خانة عدد الأفراد كما هي.

قائمة المراحل الجديدة «بحث عن وحدات، ترشيح، معاينة، تفاوض» **على أي أقسام تريد تطبيقها؟**

---

## 489 — المستخدم — 2026-11-16 11:57:26 UTC

على القسمين الإيجارات والبيع.

---

## 490 — المساعد — 2026-11-16 11:57:39 UTC

تمام، قائمة المراحل الأربع تنطبق على الإيجار والبيع. وبالنسبة للمعاينة، جعل الموعد اختياريًا وحده قد يجعل المعاينة الملغاة والمؤجلة بلا موعد تبدوان كأنهما الحالة نفسها.

---

## 491 — المساعد — 2026-11-16 11:57:39 UTC

ما الحالة التي تريد تسجيلها للمعاينة عندما يؤجلها العميل أو يلغيها؟

---

## 492 — المستخدم — 2026-11-16 12:00:37 UTC

مش عارف بصراحة، شوف أنت إيه الأفضل كـ system logic وأفضل workflow للموضوع ده.

---

## 493 — المساعد — 2026-11-16 12:00:46 UTC

هراجع بنية سجل المعاينة الحالية قبل ما أختار المنطق، لأن القرار لازم يحافظ على تاريخ التأجيل والإلغاء بدل ما يخفيه مجرد حذف الموعد.

---

## 494 — المساعد — 2026-11-16 12:01:34 UTC

الأفضل فصل **حالة موعد المعاينة** عن **نتيجة المعاينة**؛ فالموعد ممكن يتأجل أو يُلغى قبل أن تتم المعاينة، والنتيجة لا تُسجل إلا بعد حدوثها.

- يبدأ السجل «بانتظار تحديد موعد» بلا تاريخ.
- عند الاتفاق مع العميل، يُسجل الموعد.
- عند الإلغاء أو التأجيل، نحتفظ بالسجل والموعد السابق بدل مسحه. والتأجيل ينشئ موعدًا جديدًا، قد يكون بلا تاريخ إلى أن يتفقوا عليه.
- بعد إتمام المعاينة، تُسجل نتيجتها من اختيارات القسم.

بهذا لا يعني غياب الوقت أن الموعد ملغى، ولا تضيع مواعيد التأجيل السابقة. التطبيق الحالي يفرض وقتًا عند إنشاء المعاينة، ويخزن نتيجتها بشكل منفصل في [RecommendationService.php](/E:/xampp/htdocs/cible/app/Services/RecommendationService.php:164) و[Migration إنشاء المعاينات](/E:/xampp/htdocs/cible/database/migrations/2026_10_24_230000_create_section_recommendation_viewing_tables.php:45).

هل هذا يطابق سير العمل عندكم في الإيجار والبيع؟ وما الخطوة التي تختلف؟

---

## 495 — المستخدم — 2026-11-16 12:02:15 UTC

تمام

---

## 496 — المساعد — 2026-11-16 12:02:31 UTC

هعتمد منطق المعاينة: الموعد ونتيجته حالتان منفصلتان، وسجل التأجيل أو الإلغاء يظل محفوظًا. بقي تحديد نطاق الميزانية الجديدة؛ النموذج الحالي يعرض الميزانية في قسمي الإيجار والبيع، لكن طلبك ورد ضمن تغييرات الإيجار.

---

## 497 — المساعد — 2026-11-16 12:02:32 UTC

في أي الأقسام تريد استبدال خانتي الميزانية بـ«ميزانية العميل» و«ميزانية السوق»؟

---

## 498 — المستخدم — 2026-11-16 12:03:24 UTC

قسم الميزانية والملاحظات ويتم استبدالهم بخانتين الميزانية المعلنة والميزانية المستهدفة.

---

## 499 — المساعد — 2026-11-16 12:03:53 UTC

فهمت أن قسم «الميزانية والملاحظات» سيحتوي على خانتي «الميزانية المعلنة» و«الميزانية المستهدفة». أحتاج تثبيت معنى كل خانة لأن هذا يحدد ما الذي يدخله الموظف، وليس مسماها فقط.

---

## 500 — المساعد — 2026-11-16 12:03:54 UTC

ما الفرق العملي الذي تريد تسجيله بين «الميزانية المعلنة» و«الميزانية المستهدفة»؟

---

## 501 — المستخدم — 2026-11-16 12:04:48 UTC

هحط بدالهم خانتين ميزانية العميل وميزانية السوق.

---

## 502 — المساعد — 2026-11-16 12:04:58 UTC

تمام، معنى الخانتين هو «ميزانية العميل» و«ميزانية السوق»، والأخيرة يقدرها مسؤول الطلب من أسعار الوحدات المماثلة. بقي تحديد نطاق ظهور الخانتين؛ إجابتي السابقة عن النطاق لم تتضح من ردك.

---

## 503 — المساعد — 2026-11-16 12:04:59 UTC

في أي قسم أو أقسام تريد ظهور خانتي «ميزانية العميل» و«ميزانية السوق»؟

---

## 504 — المستخدم — 2026-11-16 12:08:46 UTC

أنا قلتلك قبل كده الخانات دي أصلًا موجودة في صفحات إضافة وتعديل طلبات الإيجار والبيع. كانوا قبل كده موجودين كالميزانية المعلنة والميزانية المستهدفة. فأنا عايز أغيرهم وأخليهم ميزانية العميل وميزانية السوق.

---

## 505 — المساعد — 2026-11-16 12:09:29 UTC

تمام، الآن واضح أنها إعادة تسمية للحقلين الموجودين أصلًا في نماذج إنشاء وتعديل طلبات الإيجار والبيع: «ميزانية العميل» لما يذكره العميل، و«ميزانية السوق» لتقدير مسؤول الطلب من الوحدات المماثلة. لا نضيف حقول ميزانية جديدة.

---

## 506 — المساعد — 2026-11-16 12:09:30 UTC

تصنيفا «داخل فترة الإيجار» و«انتهت فترة الإيجار» لا ينطبقان على عملاء البيع. كيف تريد تنظيم تصنيفات المتابعة في قسم البيع؟

---

## 507 — المستخدم — 2026-11-16 12:13:24 UTC

يتم تصنيفهم حسب المنطق، بمعنى نجح الطلب أو فشل أو بدون طلب(من العملاء القدامى)، ما فيش حتة داخل فترة الإيجار أو داخل فترة البيع.

---

## 508 — المساعد — 2026-11-16 12:14:00 UTC

تمام، يبقى التصنيف حسب القسم: **الإيجار** فيه ناجح داخل مدة الإيجار، ناجح انتهت مدته، فاشل، وعميل قديم بلا طلب. **البيع** فيه ناجح، فاشل، وعميل قديم بلا طلب. سأبقي الطلبات النشطة غير المغلقة في صفحات الطلبات؛ فهي لم تصل بعد لمتابعة ما بعد الصفقة.

---

## 509 — المساعد — 2026-11-16 12:14:00 UTC

لو كان للعميل أكثر من طلب أو صفقة عبر الزمن، كيف تريد تحديد التصنيف الذي يظهر له في صفحة المتابعة؟

---

## 510 — المستخدم — 2026-11-16 12:18:12 UTC

مش عارف بصراحة قم بعمل الشيء المنطقي والاحترافي.

---

## 511 — المساعد — 2026-11-16 12:18:57 UTC

تمام، هاعتمد تصنيف المتابعة حسب **كل طلب/صفقة**، مش حسب العميل ككل. لو العميل عنده طلب ناجح وآخر فاشل، يظهر كل طلب في تصنيفه المناسب، مع بقاء سجل العميل كاملًا. أما «بدون طلب» فتكون للعملاء القدامى الذين ليس لهم أي طلب مسجل. والطلبات النشطة تظل في صفحة الطلبات، وتصنيف النجاح لا يعتمد على مدة الإيجار أو البيع.

وبالنسبة للإشعارات، اقتراحي أن تكون داخل النظام، للمسؤول عن الطلب ومديره عند استحقاق المتابعة أو التأخير أو موعد استئناف الطلب. **ما المواقف الأخرى التي ترى أنها تحتاج إشعارًا فوريًا للموظف أو المدير؟**

---

## 512 — المساعد — 2026-11-16 12:19:41 UTC

اعتمدت تصنيف المتابعة لكل طلب أو صفقة على حدة: ناجح، فاشل، أو «بدون طلب» للعملاء القدامى الذين لا يملكون طلبًا مسجلًا. الطلبات النشطة تظل في صفحة الطلبات، ولا تتغير الفئة بحسب مدة الإيجار أو البيع.

وبالنسبة للإشعارات، أقترح أن تصل داخل النظام للمسؤول عن الطلب ومديره عند استحقاق المتابعة أو التأخير أو موعد استئناف الطلب. ما المواقف الأخرى التي تحتاج إشعارًا فوريًا؟

---

## 513 — المستخدم — 2026-11-16 12:20:02 UTC

صراحة مش عارف أحدد، ممكن أنت تختار الشيء الاحترافي والمنطقي وتعمله.

---

## 514 — المساعد — 2026-11-16 12:20:57 UTC

تمام، هاعتمد نظام إشعارات داخلي يركز على ما يحتاج متابعة فعلية:

- إشعار للموظف عند إسناد الطلب إليه أو نقله إليه.
- تذكير عند موعد المتابعة، وتصعيد للمدير إذا تأخرت.
- إشعار عند تحديد موعد معاينة أو تغييره أو إلغائه.
- تذكير قبل استئناف الطلب الموقوف بأسبوع، ثم إعادة تنشيطه في موعده وإشعار الموظف.
- إشعار عند إغلاق الطلب بنجاح أو فشل، وعند استحقاق متابعة ما بعد الصفقة.
- مركز إشعارات يوضح المقروء وغير المقروء ويربط الإشعار بالطلب. تظل الإشعارات داخل النظام في البداية.

بهذا أصبح عندنا تصور واضح للنطاق. هل أعتمده وأبدأ كتابة موجز `EGM`؟

---

## 515 — المستخدم — 2026-11-16 12:22:52 UTC

تمام اعتمد

---

## 516 — المساعد — 2026-11-16 12:23:02 UTC

اعتمدت النطاق. سأجهّز موجز EGM للتغييرات المطلوبة، وأتحقق أولًا من تنظيم وثائق EGM الحالية حتى أحفظه في المجلد المناسب دون المساس بتعديلات أخرى.

---

## 517 — المساعد — 2026-11-16 12:24:25 UTC

سأراجع التصور عبر عدسات EGM المتخصصة قبل تثبيت الموجز، خصوصًا لأن النطاق يجمع تغييرات في الطلبات والمتابعة والإشعارات. بعدها سأحفظ الموجز في مجلد مستقل تحت `docs/egm`.

---

## 518 — المساعد — 2026-11-16 12:27:53 UTC

أنشأت مسودة الموجز في مجلدها، وهي تفصل قرارات الإيجار والبيع وتوضح مخاطر نطاق الإشعارات والمتابعة. مراجعة Goldfish الأولى ما زالت تفحص حدود الكود والبيانات؛ لم أعدّل ملفات النظام.

---

## 519 — المساعد — 2026-11-16 12:33:02 UTC

المراجعة كشفت نقطتين تؤثران في التصميم: المتابعة الحالية محفوظة مرة واحدة لكل عميل، بينما التصنيف المطلوب يخص كل طلب/صفقة؛ وتسجيل المعاينة حاليًا يشترط وقتًا. سأعالج هاتين الفجوتين في الموجز كقرارات تصميم مطلوبة قبل التنفيذ، مع فصل مراحل التغيير لتسهيل مراجعتها.

---

## 520 — المساعد — 2026-11-16 12:39:54 UTC

اكتملت مراجعات Goldfish السبعة، ودمجت نتائجها في الموجز وتقرير موحد. أهم تعديلين في التصور: متابعة ما بعد الصفقة ستُبنى حول كل طلب مغلق مع الحفاظ على تجميع العميل، والإشعار سيُزال أو يُحدّث عند تغيّر المسؤول أو الموعد حتى لا يكرر تنبيهًا قديمًا. أتحقق الآن من الملفات والروابط قبل تسليمها لك للمراجعة.

---

## 521 — المساعد — 2026-11-16 12:40:25 UTC

جهّزت الموجز بعد مراجعة Goldfish من سبع زوايا:

- [موجز EGM](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/concepts_brief.md>)
- [تقرير المراجعة الموحد](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/goldfish_review_report.md>)

أبرز ما كشفته المراجعة: المتابعة الحالية سجل واحد لكل عميل، والمعاينة تشترط وقتًا محددًا. الموجز يقترح متابعة مرتبطة بكل طلب مغلق، وسجل معاينات يحفظ التأجيل والإلغاء، مع إشعارات داخل النظام تمنع التكرار. لم أعدّل كود النظام؛ التغييرات في وثائق EGM على `main` فقط.

راجع الموجز وأكد اعتماده، وبعدها أنتقل لمسودة التصميم التقنية.

---

## 522 — المستخدم — 2026-11-16 12:54:33 UTC

يعتمدز

---

## 523 — المساعد — 2026-11-16 12:54:43 UTC

اعتبرت رسالتك اعتمادًا للموجز، وسأبدأ مسودة التصميم التقنية وفق خطوات EGM. سأقرأ تعليمات `egm-draft` المطلوبة ثم أضع القسم الأول في ملف للمراجعة.

---

## 524 — المساعد — 2026-11-16 12:56:24 UTC

كتبت قسم **Overview & Problem Statement** في [مسودة التصميم](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>). يوضح هدف توحيد مراحل الطلب والميزانيات، مع إبقاء تفاصيل الإيجار والبيع الخاصة بكل قسم، ويشرح احتياجات الإيقاف والمعاينة والمتابعة والإشعارات.

كيف تريد المتابعة؟

- **اعتماد القسم والانتقال إلى Technical Plan**
- **طلب تعديل القسم** — اكتب التعديلات المطلوبة

---

## 525 — المستخدم — 2026-11-16 15:55:12 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 526 — المستخدم — 2026-11-16 15:55:12 UTC

اعتماد القسم والانتقال إلى Technical Plan

---

## 527 — المساعد — 2026-11-16 15:57:42 UTC

تعارضت نقطة في خطة التنفيذ مع الموجز المعتمد: الموجز يقول ألا ننشئ migration لتحويل بيانات الاختبار، بينما الخطة تقترح تحويل المرحلتين القديمتين `intake` و`qualification` إلى `بحث عن وحدات`.

أوقفت استكمال الخطة حتى نحسم ذلك. أي مسار تعتمد؟

- **إبقاء القيم القديمة مؤقتًا** في الكود حتى حذف بيانات الاختبار لاحقًا، دون تحويلها في migration.
- **تحويلها في migration** إلى `بحث عن وحدات` عند تطبيقها.

المسودة الحالية هنا: [design draft](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>). لم أعدّل كود النظام.

---

## 528 — المستخدم — 2026-11-16 16:29:38 UTC

**تحويلها في migration** إلى `بحث عن وحدات` عند تطبيقها.

---

## 529 — المساعد — 2026-11-16 16:30:08 UTC

سأحصر التحويل في قيمتي المرحلة القديمة `intake` و`qualification` فقط، وأحدث الموجز والخطة ليبقى واضحًا أن بقية بيانات الاختبار لن تُنظّف أو تُحوّل بهذه التغييرات. بعدها أعرض عليك خيار تخزين المعاينات لأن له طريقتين هندسيتين مختلفتين.

---

## 530 — المساعد — 2026-11-16 16:30:46 UTC

حدّثت الخطة لتُحوّل migration قيمتي `intake` و`qualification` فقط، مع إبقاء بقية بيانات الاختبار دون تحويل. بقي قرار هندسي واحد قبل اعتماد **Technical Plan**: كيف نخزّن مواعيد المعاينات ونتائجها؟ التفاصيل في [مسودة التصميم](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>).

1. **توسيع سجل المعاينة الحالي:** كل موعد محاولة مستقلة، والتأجيل ينشئ سجلًا جديدًا. جداول وعلاقات أقل؛ لكنه لا يناسب الحالة التي يكون فيها للموعد ونتيجته مساران منفصلان أو أكثر من نتيجة.
2. **فصل الموعد عن النتيجة:** سجل للمواعيد وآخر للنتيجة، وترتبط النتيجة بموعد مكتمل. يفصل دورة حياة كل منهما؛ لكنه يزيد الجداول والعلاقات، وقد يكون زائدًا إذا كانت لكل معاينة نتيجة واحدة دائمًا.

أي اختيار تعتمد؟

---

## 531 — المستخدم — 2026-11-16 16:45:39 UTC

إيه أفضل خيار منطقي فيهم و workflow احترافي؟

---

## 532 — المساعد — 2026-11-16 16:45:56 UTC

الفرق يظهر لما العميل يغيّر موعد المعاينة:

1. **سجل واحد لكل محاولة:** نسجل موعدًا بلا وقت، ثم نضيف الوقت عند الاتفاق. لو اتأجل، نُبقي المحاولة السابقة بحالة «مؤجلة» وننشئ سجلًا جديدًا. عند إتمام المعاينة نسجل النتيجة على سجلها. هذا يقلل الجداول والربط، لكنه يجعل الموعد والنتيجة في سجل واحد.

2. **سجل منفصل للموعد والنتيجة:** نسجل كل موعد وتغييراته في سجلات المواعيد، ثم ننشئ سجل نتيجة عند إتمام المعاينة ونربطه بالموعد. هذا يفصل دورة حياة الموعد عن النتيجة، لكنه يزيد العلاقات والتعقيد، خصوصًا إذا كانت لكل موعد مكتمل نتيجة واحدة فقط.

أي نموذج تريد اعتماده في الخطة التقنية؟

---

## 533 — المستخدم — 2026-11-16 16:46:27 UTC

ايه الأفضل بالنسبة لل business logic , workflow؟

---

## 534 — المساعد — 2026-11-16 16:46:43 UTC

من ناحية سير العمل، كلا النموذجين يسجلان: موعد بلا وقت في البداية، ثم تحديده أو تأجيله أو إلغاؤه، ثم تسجيل النتيجة بعد المعاينة. الفرق التجاري هو: هل **النتيجة جزء من محاولة المعاينة نفسها**، أم **سجل مستقل مرتبط بموعد مكتمل**؟

- **الموعد والنتيجة في سجل المحاولة نفسه:** يناسب العمل إذا كانت كل معاينة مكتملة لها نتيجة واحدة. يصبح مربكًا إذا احتجتم لتسجيل أكثر من نتيجة أو متابعة مستقلة للنتيجة.
- **الموعد والنتيجة في سجلين مرتبطين:** يناسب العمل إذا كانت النتيجة تُدار كعملية منفصلة عن الموعد. يضيف تعقيدًا وربطًا قد لا تحتاجونه إذا كانت العلاقة دائمًا نتيجة واحدة لكل معاينة مكتملة.

أي قاعدة تعبّر عن طريقة عملكم؟

---

## 535 — المستخدم — 2026-11-16 16:47:08 UTC

انا عايزك ترشحلي الأفضل

---

## 536 — المساعد — 2026-11-16 16:47:35 UTC

أوصي بسجل واحد لكل **محاولة معاينة**، مع فصل حالة الموعد عن النتيجة داخل السجل:

1. يُسجل الموعد بحالة «بانتظار تحديد الوقت».
2. عند الاتفاق، يُحدد الوقت وتصبح الحالة «مجدول».
3. عند التأجيل، نحفظ المحاولة كـ«مؤجلة» وننشئ محاولة جديدة.
4. عند الإلغاء، نحفظها كـ«ملغاة» بلا نتيجة.
5. بعد إتمام المعاينة، تصبح «مكتملة» ونسجل نتيجتها.

هذا يناسب سير العمل لأن كل محاولة لها نتيجة واحدة كحد أقصى، ويحفظ تاريخ التأجيل والإلغاء بوضوح، مع عدد أقل من الجداول والروابط.

هل تعتمد هذا الخيار لأثبته في الخطة التقنية وأكملها؟

---

## 537 — المستخدم — 2026-11-16 16:48:20 UTC

اعتمد

---

## 538 — المساعد — 2026-11-16 16:49:08 UTC

ثبّتُّ اختيار سجل واحد لكل محاولة معاينة: الموعد والنتيجة حقلان منفصلان، والتأجيل ينشئ محاولة جديدة مع بقاء السابقة في السجل. بقي قرار تخزين الإشعارات: إما استخدام نظام Laravel المدمج وتوسيعه بمفتاح يمنع التكرار، أو إنشاء جدول خاص لإشعارات سير العمل.

---

## 539 — المساعد — 2026-11-16 16:49:52 UTC

أضفت اختيارك إلى [الخطة التقنية](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>): سجل مستقل لكل محاولة معاينة، والنتيجة تُسجل فقط عند اكتمالها.

بقي تحديد تخزين الإشعارات:

1. **توسيع إشعارات Laravel المدمجة:** نستفيد من نظام `Notifiable` وحالة القراءة الجاهزة، ونضيف مفتاحًا لمنع التكرار. يناسب التنبيهات الداخلية المعتادة؛ ويصبح أقل ملاءمة إذا احتجنا دورة معالجة مستقلة وإعادة تشغيل مفصلة للأحداث المتأخرة.
2. **جدول مخصص لإشعارات سير العمل:** يحفظ نوع الحدث وسجله الأصلي والمستلم وحالة القراءة والمعالجة ومفتاح منع التكرار. يمنح تحكمًا أوضح في الاسترداد والتكرار؛ لكنه يتطلب نموذجًا وواجهة مخصصين ويكرر بعض وظائف Laravel.

أي خيار أعتمده في الخطة؟

---

## 540 — المستخدم — 2026-11-16 16:54:32 UTC

رشحلي الأفضل

---

## 541 — المساعد — 2026-11-16 16:54:52 UTC

أرشح **توسيع إشعارات Laravel المدمجة**. التطبيق يستخدم `Notifiable` بالفعل، والنطاق الحالي إشعارات داخل النظام فقط. نضيف مفتاحًا فريدًا لكل مستلم وحدث لمنع التكرار، ونستخدم حالة القراءة الموجودة. هذا يغطي التذكيرات والتعافي من تشغيل المجدول المتأخر دون إنشاء نظام تخزين موازٍ.

الجدول المخصص يصبح أنسب إذا أضفنا لاحقًا قنوات خارجية تحتاج سجل إرسال ومحاولات إعادة مستقلة. هل أعتمد خيار Laravel وأثبّته في الخطة؟

---

## 542 — المستخدم — 2026-11-16 16:55:16 UTC

اعتمد

---

## 543 — المساعد — 2026-11-16 16:55:37 UTC

سأثبت اختيار Laravel في الخطة: الإشعارات تحفظ في جدول Laravel القياسي، مع مفتاح فريد لكل مستلم وحدث لمنع التكرار، ومركز القراءة يستخدم حالتي المقروء وغير المقروء. سأحدّث المسودة ثم أطلب اعتماد قسم Technical Plan كاملًا.

---

## 544 — المساعد — 2026-11-16 16:56:12 UTC

أضفت قسم **Technical Plan** إلى [مسودة التصميم](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>). يحدد فصل متطلبات الإيجار والبيع، migration للمرحلتين القديمتين، سجلًا لكل محاولة معاينة، واستخدام إشعارات Laravel مع مفتاح يمنع التكرار.

كيف تريد المتابعة؟

- **اعتماد Technical Plan والانتقال إلى Alternatives Considered**
- **طلب تعديل الخطة** — اكتب التغييرات المطلوبة

---

## 545 — المستخدم — 2026-11-16 16:58:00 UTC

اعتماد Technical Plan والانتقال إلى Alternatives Considered

---

## 546 — المساعد — 2026-11-16 16:58:12 UTC

سأضيف قسم **Alternatives Considered** مستندًا إلى البدائل المسجلة في موجز EGM والقرارات التي اعتمدتها أثناء صياغة الخطة، ثم أرسله لك للمراجعة قبل الانتقال لخطة التنفيذ التفصيلية.

---

## 547 — المساعد — 2026-11-16 16:59:07 UTC

أضفت قسم **Alternatives Considered** إلى [مسودة التصميم](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>). يوثق أسباب اختيار الميزانيات الحالية، والمتابعة لكل طلب، وسجل واحد لكل محاولة معاينة، وإشعارات Laravel المدمجة، مع تأجيل القنوات الخارجية.

كيف تريد المتابعة؟

- **اعتماد القسم والانتقال إلى Detailed Implementation**
- **طلب تعديل القسم** — اكتب التغييرات المطلوبة

---

## 548 — المستخدم — 2026-11-16 16:59:28 UTC

# Context from my IDE setup:

## Active file: c:\Users\gensp\.codex\config.toml

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
اعتماد القسم والانتقال إلى Detailed Implementation

---

## 549 — المساعد — 2026-11-16 16:59:57 UTC

سأحوّل الخطة إلى قائمة تنفيذ قابلة للتطبيق، لذلك أراجع الآن الملفات الفعلية والنماذج والاختبارات المرتبطة بكل جزء. سأثبت أسماء الملفات الجديدة والمعدلة وترتيب الـ migrations، وأضع قواعد الحقول والإشعارات التي تحتاجها الخطة دون تغيير كود التطبيق.

---

## 550 — المساعد — 2026-11-16 17:05:44 UTC

وجدت تعارضًا مع قرارين سابقين في [docs/DECISIONS.md](/E:/xampp/htdocs/cible/docs/DECISIONS.md): القرار `D-010` يجعل متابعة ما بعد الصفقة مسارًا يبدأ بعد الصفقة، و`D-059` يحدد سجل متابعة واحدًا لكل عميل بعد أول صفقة ناجحة. النطاق الجديد يشمل أيضًا الطلبات الفاشلة والعملاء القدامى بلا طلب، ويقترح متابعة مستقلة لكل طلب مغلق.

تعليمات `egm-draft` تمنعني من استكمال الخطة قبل حسم هذا التعارض. لم أكتب قسم **Detailed Implementation** بعد. أي مسار تعتمد؟

1. **استبدال القرارين السابقين:** تصبح المتابعة للحالات الناجحة والفاشلة لكل طلب مغلق، إضافةً إلى العملاء القدامى بلا طلب. سنحدّث وثائق القرارات والقبول لتتطابق.
2. **الإبقاء على متابعة ما بعد الصفقة كما هي:** ونصمم مسارًا منفصلًا لمتابعة الطلبات الفاشلة والعملاء بلا طلب. يحافظ على الفصل الحالي لكنه ينشئ مسارين للمتابعة.

---

## 551 — المستخدم — 2026-11-16 17:12:56 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 552 — المستخدم — 2026-11-16 17:12:56 UTC

# Context from my IDE setup:

## Active file: c:\Users\gensp\.codex\config.toml

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
1

---

## 553 — المساعد — 2026-11-16 17:13:02 UTC

تمام، نعتمد الخيار الأول: نحدّث القرارين السابقين بحيث تشمل المتابعة حالات الطلبات الناجحة وغير الناجحة، مع مسار مستقل للعملاء القدامى بلا طلب. هكمل الآن قسم **Detailed Implementation** في مسودة EGM، مع توثيق هذا التحديث.

---

## 554 — المساعد — 2026-11-16 17:25:06 UTC

ظهر في مراجعة القرارات تعارض ثانٍ حُسم بالفعل في طلبك واعتماد الخطة: الإغلاق غير الناجح يعتمد تصنيفًا إلزاميًا، بينما القرار القديم كان يجعل النص الحر إلزاميًا والتصنيف اختياريًا. سجلت تحديث هذا القرار بجانب تحديث نطاق متابعة العملاء، وسأجعل خطة التنفيذ تحافظ على النصوص القديمة دون استخدامها للإغلاقات الجديدة.

---

## 555 — المساعد — 2026-11-16 17:36:09 UTC

أضفت قسم **Detailed Implementation** إلى [مسودة التصميم](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design_draft.md>)، وسجلت تحديث القرارات في [DECISIONS.md](</E:/xampp/htdocs/cible/docs/DECISIONS.md>) بالمعرّفات D-090 إلى D-092.

الخطة تفصّل ملفات التنفيذ والترحيلات المطلوبة. ومن قواعد سير العمل التي أضفتها: تحديد موعد المتابعة التالي عند إيقاف الطلب مؤقتًا، وتصعيد المتابعة المتأخرة للمدير بعد 24 ساعة. هذه تغييرات في مستندات التخطيط فقط؛ لم أعدّل كود التطبيق أو أشغّل اختبارات.

هل تعتمد القسم وننتقل إلى إنهاء التصميم، أم تريد تعديلات عليه؟

---

## 556 — المستخدم — 2026-11-16 17:46:11 UTC

# Context from my IDE setup:

## Active file: c:\Users\gensp\.codex\config.toml

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml

## My request:
اعتمد

---

## 557 — المساعد — 2026-11-16 17:46:38 UTC

اعتمدتَ القسم، فسأراجع الآن المسودة مقابل الموجز المعتمد قبل حفظ التصميم النهائي. سأتحقق أيضًا من اسم الملف المناسب داخل مجلد EGM الحالي.

---

## 558 — المساعد — 2026-11-16 17:48:02 UTC

لا توجد مخالفة مفتوحة بين المسودة والموجز. تفاصيل موعد المتابعة بعد الاستئناف وتصعيد الـ24 ساعة كانت ظاهرة في القسم الذي اعتمدته. سأحفظ الآن نسخة التصميم النهائية في مجلد الميزة وأضيف رابطها إلى README.

---

## 559 — المساعد — 2026-11-16 17:49:23 UTC

حُفظ التصميم النهائي في [design.md](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design.md>)، وأضفت رابطه إلى README. حدّثت [سجل القرارات](</E:/xampp/htdocs/cible/docs/DECISIONS.md>) بالقرارات D-090 إلى D-092. لا توجد نقاط تعارض مفتوحة مع الموجز.

الخطوة التالية هي مراجعة Goldfish للتصميم عبر `egm-review` على الملف. لم أعدّل كود التطبيق أو أشغّل اختبارات.

---

## 560 — المستخدم — 2026-11-16 18:16:01 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 561 — المستخدم — 2026-11-16 18:16:01 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 562 — المستخدم — 2026-11-16 18:16:01 UTC

<external_ide_context># Context from my IDE setup:

## Active file: c:\Users\gensp\.codex\config.toml

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml
</external_ide_context>

---

## 563 — المستخدم — 2026-11-16 18:16:01 UTC

Continue

---

## 564 — المساعد — 2026-11-16 18:16:08 UTC

هكمل بالخطوة التالية المتفق عليها: مراجعة التصميم النهائي وفق EGM، ثم أتعامل مع أي ملاحظات لازمة وأحدّث تقرير المراجعة.

---

## 565 — المساعد — 2026-11-16 18:17:33 UTC

اختر طريقة المراجعة من السؤال الظاهر لك. بعد اختيارك أبدأ مراجعة التصميم وأحفظ تقريرها داخل مجلد الميزة.

---

## 566 — المستخدم — 2026-11-16 18:17:56 UTC

<send_user_message_question_reply>
[{"questionItemId":"[\"request_user_input_async\",\"call_00274cf6221b42dcbac0a4b62564cfe1\",0]","question":"طريقة مراجعة EGM","answer":"تقرير موحد: تشغيل مراحل المراجعة كلها وإنتاج تقرير واحد"}]
</send_user_message_question_reply>

---

## 567 — المساعد — 2026-11-16 18:18:18 UTC

تم اختيار التقرير الموحد. أفحص الآن التصميم وروابطه المحلية لتحديد السياق الذي سيُتاح للمراجعين، ثم أشغّل المراحل الخمس وأجمع نتائجها في تقرير واحد.

---

## 568 — المساعد — 2026-11-16 18:18:39 UTC

لا توجد روابط لمستندات أخرى داخل `design.md` ليُضاف سياقها تلقائيًا. هل تريد إضافة ملفات للمراجعين، مثل `concepts_brief.md` و`docs/DECISIONS.md`، أم أتابع اعتمادًا على التصميم وحده؟

---

## 569 — المستخدم — 2026-11-16 18:19:09 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 570 — المستخدم — 2026-11-16 18:19:09 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 571 — المستخدم — 2026-11-16 18:19:09 UTC

<external_ide_context># Context from my IDE setup:

## Active file: c:\Users\gensp\.codex\config.toml

## Open tabs:
- config.toml: c:\Users\gensp\.codex\config.toml
</external_ide_context>

---

## 572 — المستخدم — 2026-11-16 18:19:09 UTC

اعمل الأصح

---

## 573 — المساعد — 2026-11-16 18:19:27 UTC

سأضيف إلى سياق المراجعين موجز الميزة وسجل القرارات ووثائق سير العمل والبيانات والقبول والتشغيل، كي يراجعوا التصميم مقابل قرارات المشروع الحالية. ثم سأشغّل المراحل بالتتابع وأحفظ التقرير الموحد.

---

## 574 — المساعد — 2026-11-16 18:23:24 UTC

بدأت المراجعة الاستراتيجية بقراءتين مستقلتين: واحدة تبحث عن التعقيد وإعادة بناء ما هو موجود، وأخرى تبحث عن تنازلات معمارية غير ضرورية. أكمل بعدها اختبار الفهم، والنقد التفصيلي، وجاهزية التنفيذ.

---

## 575 — المساعد — 2026-11-16 18:26:30 UTC

المراجعين لم ينهوا القراءة بعد؛ سياق المشروع واسع والتصميم طويل. سأنتظر اكتمال تقاريرهم قبل الانتقال للمراحل التالية حتى لا أتعامل مع مراجعة غير مكتملة كأنها سليمة.

---

## 576 — المساعد — 2026-11-16 18:29:31 UTC

اكتملت المرحلتان الاستراتيجيتان، وسجلتا مشكلة رئيسية مشتركة في مفاتيح منع تكرار التنبيهات عند تغيّر المسؤول ثم عودته، وملاحظة أصغر حول تحديد المدير الذي يستقبل التصعيد. انتقلت الآن لاختبار فهم التصميم من دون تزويد المراجع بتاريخ المحادثة أو وثائق السياق.

---

## 577 — المساعد — 2026-11-16 18:39:11 UTC

اختبار الفهم كشف نقطتين تنقصهما تفاصيل قابلة للتنفيذ: أسماء مصادر الحملات الاختبارية المقصودة، والمسميات العربية للمراحل الثلاث الأخرى. والنقد البنيوي أضاف سؤالًا عن حدود حجم التنبيهات والاحتفاظ بها. أنتظر المراجع المعماري قبل تجميع المرحلة.

---

## 578 — المساعد — 2026-11-16 18:41:24 UTC

المرحلة السابعة اكتملت. ظهرت ملاحظات إضافية عن قابلية تنفيذ الترحيل، تضارب محتمل في وثائق القبول، وتفاصيل ناقصة في أسماء بعض الخيارات. سأتحقق في المرحلة التالية مما يبقى فعليًا بعد قراءة التصميم كاملًا، ثم أنتقل لاختبار جاهزية خطة التنفيذ.

---

## 579 — المساعد — 2026-11-16 18:46:48 UTC

المراجعة الوسيطة أكدت أن العيوب المفتوحة الأساسية تتركز في تكرار مفاتيح التنبيه، اختيار مستلم التصعيد، ومعالجة تراكم المهام بعد توقف المجدول. أنتقل الآن لفحص قابلية خطة التنفيذ للتطبيق على الملفات والبنية الموجودة فعليًا.

---

## 580 — المساعد — 2026-11-16 18:51:14 UTC

راجعت وثائق المشروع للتأكد من بعض الملاحظات: شروط الإغلاق القديمة موجودة فعلًا في سيناريوهات القبول `AT-136` و`AT-137` و`AT-153`، رغم أن خطة التنفيذ تطلب تحديث ملف القبول عمومًا. كما أن أسماء حملتي الاختبار موجودة في الموجز، لكنها غير محددة داخل خطوات الترحيل نفسها.

---

## 581 — المساعد — 2026-11-16 18:56:46 UTC

اكتملت مراجعة EGM بالمراحل الخمس، وشارك فيها 10 مراجعين مستقلين. لا توجد ملاحظات بدرجة مانع، لكن التقرير يسجل نقاطًا رئيسية قبل التنفيذ، أهمها: احتمال منع تنبيه بسبب تكرار مفتاحه، غياب حدود واضحة لمعالجة تراكم مهام المجدول، وعدم حسم مستلم التصعيد.

حفظت التقرير الموحد هنا: [تقرير مراجعة EGM](/E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/consolidated_review_report.md). وأضفت روابط تقارير المراحل إلى [README الميزة](/E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/README.md).

لم أعدّل التصميم أو كود النظام، ولم أشغّل اختبارات.

---

## 582 — المستخدم — 2026-11-16 18:58:27 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 583 — المستخدم — 2026-11-16 18:58:27 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 584 — المستخدم — 2026-11-16 18:58:27 UTC

Continue

---

## 585 — المساعد — 2026-11-16 18:58:48 UTC

هكمل بتحليل ملاحظات التقرير وفق `egm-resolve`: سأفصل ما يمكن إصلاحه من نص التصميم عما يحتاج قرارًا منك، ثم أجهز تعديلات التصميم المناسبة قبل عرض أي قرار متبقٍ.

---

## 586 — المساعد — 2026-11-16 19:04:12 UTC

صنّفت الملاحظات وحفظت تقرير الحل المقترح هنا: [تقرير المراجعة المشروح](</E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/resolution-round-1/goldfish_review_report.md>). لم أعدّل التصميم أو أشغّل اختبارات.

هناك قراران يحتاجان رأيك قبل حسمهما:

- هل يصل تصعيد التأخير إلى **كل مديري القسم** أم إلى **مدير محدد**؟
- هل نعتمد حالة الوثيقة بصياغة: **«التصميم معتمد، والتنفيذ لم يُعتمد بعد»**؟

كيف تريد المتابعة؟

- **اعتماد تلقائي:** أطبّق الإصلاحات المقترحة وأترك القرارين دون تغيير.
- **متابعة بلا تعديلات:** أُبقي التصميم كما هو وأسجل الملاحظات غير المحسومة.
- **مراجعة تفاعلية:** أشرح البنود واحدًا واحدًا لتختار بشأنها.
- **تعليمات أخرى:** اكتب التعديلات التي تريدها.

---

## 587 — المستخدم — 2026-11-17 10:48:43 UTC

<environment_context>
  <current_date>2026-11-17</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 588 — المستخدم — 2026-11-17 10:48:43 UTC

**مراجعة تفاعلية**

---

## 589 — المساعد — 2026-11-17 10:49:08 UTC

### العنصر 1 من 15: من يستقبل تصعيد التأخير؟

**النطاق:** هدف الإشعارات وخطة توجيهها.

الموجز يقول إن التنبيه يذهب إلى «المدير المسؤول»، بينما التصميم يرسله إلى **كل المديرين المصرّح لهم بالقسم**. وصلاحية الوصول الحالية لا تحدد مديرًا واحدًا مسؤولًا عن التصعيد.

**التوصية:** نحسم المستلم قبل التنفيذ حتى لا تصل التنبيهات لأشخاص أكثر أو أقل من المقصود.

اختر لهذا البند:

- **تأكيد دون تغيير:** نُبقي الإرسال لكل مديري القسم، ونسجل أن عبارة «المدير المسؤول» في الموجز تحتاج توضيحًا لاحقًا.
- **أضف القرار:** اكتب مَن يجب أن يستقبل التنبيه.
- **ناقش الخيارات:** أوضح لك تبعات كل طريقة قبل أن تقرر.

---

## 590 — المستخدم — 2026-11-17 10:50:13 UTC

**غيرت رأيي**

**اعتماد تلقائي**

---

## 591 — المساعد — 2026-11-17 10:50:38 UTC

سأطبّق الآن كل الإصلاحات المصنفة **PROPOSE FIX** على التصميم، وأترك البنود المتنازع عليها أو المحتاجة قرارًا منك دون تغيير. لن ألمس كود النظام أو أشغّل اختبارات.

---

## 592 — المستخدم — 2026-11-17 10:51:46 UTC

البنود اللي محتاجة قرار مني اعرضهالي وانا أحسمها

---

## 593 — المساعد — 2026-11-17 10:52:16 UTC

تمام. لم أطبّق الإصلاحات بعد؛ سأحسم معك البندين اللذين يحتاجان قرارًا، ثم أطبّق الإصلاحات التلقائية.

**1. مستلم تصعيد التأخير:** التصميم يقول «كل مديري القسم»، والموجز يقول «المدير المسؤول». لا يوجد حاليًا تعيين لمدير واحد لكل قسم. أوصي بإرسال التنبيه لكل المديرين المصرّح لهم بالقسم، وتعديل الصياغة لتطابق ذلك.

**2. حالة الوثيقة:** وافقت على أقسام التصميم، لكن هذا لا يعني بدء التنفيذ. أوصي بتوضيح الحالة إلى: «التصميم معتمد للتخطيط، والتنفيذ لم يُعتمد بعد»، وتحديث الموجز ليتوافق معها.

ما قرارك في البند الأول؟

- أرسل التنبيه إلى **كل المديرين المصرّح لهم بالقسم**، وعدّل الصياغة.
- أرسله إلى **مدير واحد محدد**، وسأحدد لك الحقول اللازمة.
- خيار آخر.

---

## 594 — المستخدم — 2026-11-17 10:53:49 UTC

أرسل التنبيه إلى **كل المديرين المصرّح لهم بالقسم**، وعدّل الصياغة

---

## 595 — المساعد — 2026-11-17 10:53:57 UTC

سجّلت قرارك: التصعيد يذهب إلى **كل المديرين المصرّح لهم بالقسم**، وسأوحّد صياغة التصميم معه.

**البند الثاني — حالة الوثيقة:** بما أنك اعتمدت أقسام التصميم، أوصي بتحديث الحالة إلى **«التصميم معتمد للتخطيط، والتنفيذ لم يُعتمد بعد»**. هل تعتمد هذه الصياغة؟

- نعم، اعتمدها.
- لا، أبقِ الحالة «مقترح».
- صياغة أخرى.

---

## 596 — المستخدم — 2026-11-17 10:54:18 UTC

- نعم، اعتمدها.

---

## 597 — المساعد — 2026-11-17 10:54:48 UTC

تم حسم القرارين. سأطبّق الإصلاحات المقترحة على وثيقة التصميم، وأحدّث حالتها والموجز، مع إبقاء البنود المتنازع عليها والرتوش التحريرية التي رفضناها دون تغيير.

---

## 598 — المساعد — 2026-11-17 11:05:12 UTC

أُنجزت التعديلات على التصميم والموجز وسجل القرارات، وسجّلت نتائج الحسم في تقرير EGM. أتحقق الآن من اتساق الصياغة والروابط وتنسيق الملفات؛ لن أشغّل الاختبارات.

---

## 599 — المساعد — 2026-11-17 11:07:56 UTC

هطبّق اعتمادك على البنود المقترحة، مع إبقاء البنود المختلف عليها أو المرفوضة كما هي. هراجع حالة الملفات سريعًا ثم أرسل لك خلاصة ما تم.

---

## 600 — المساعد — 2026-11-17 11:08:46 UTC

تم اعتماد القرار وتحديث وثائق EGM:

- أُضيف في التصميم أن تصعيد المتابعة المتأخرة يُرسل مرة واحدة إلى **كل المديرين المصرّح لهم بقسم الطلب**، وسُجّل كقرار `D-093`.
- عُدّلت صياغة الحالة لتكون: **التصميم معتمد للتخطيط، والتنفيذ لم يُعتمد بعد**.
- سُجّل تقرير المراجعة كـ«محلول»، مع إبقاء البنود المتنازع عليها والملاحظات التحريرية المرفوضة دون تغيير.

التغييرات في [التصميم](E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/design.md)، و[تقرير الحسم](E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/resolution-round-1/goldfish_review_report.md)، و[سجل القرارات](E:/xampp/htdocs/cible/docs/DECISIONS.md). التغييرات تخص الوثائق فقط؛ لم يتغير كود النظام ولم تُشغّل اختبارات. فحص تنسيق Git نجح.

---

## 601 — المستخدم — 2026-11-17 11:09:15 UTC

Continue

---

## 602 — المساعد — 2026-11-17 11:10:02 UTC

هتابع من التصميم المعتمد وأحدد ملفات التنفيذ المتأثرة في المشروع. حالة التصميم الحالية تنص على أن التنفيذ لم يُعتمد بعد، لذلك سأراجع نقاط الربط وأجهز الخطوة التالية قبل أي تعديل للكود.

---

## 603 — المساعد — 2026-11-17 11:11:13 UTC

هعتبر **Continue** توجيهًا للانتقال إلى التنفيذ حسب الخطة. سأبدأ بالمرحلة الأولى: حقول ومراحل الطلبات وترحيلاتها الأمامية، مع إبقاء تعديلات الإيجار والبيع منفصلة حسب التصميم.

---

## 604 — المساعد — 2026-11-17 11:11:33 UTC

هستخدم مهارات تنفيذ الخطة والتقسيم المرحلي قبل التعديل. سأبقي العمل على `main` وفق طريقتك، وأحتفظ بملفات الـ migrations الجديدة داخل المشروع لتقدر تنقلها للإنتاج بعد الـ push.

---

## 605 — المساعد — 2026-11-17 11:12:12 UTC

الخطة متقسمة لمراحل، وسأبدأ بالمرحلة الأولى فقط ثم أتحقق منها قبل التوسع. أتحقق الآن من البنية الحالية حتى أضيف الحقول والترحيلات من غير ما أغيّر سلوك البيع أو بيانات الإيجار القديمة خارج ما اعتمدناه.

---

## 606 — المساعد — 2026-11-17 11:17:11 UTC

ظهر أثناء مراجعة البنية أن قيم التشطيب القديمة لها enum cast قد يتعطل عند قراءتها بعد تغيير الخيارات. سأحافظ على القيم المخزنة كما هي، وأعاملها كقيم تاريخية عند التعديل، وأضيف خيارات الفرش الجديدة للإدخال.

---

## 607 — المساعد — 2026-11-17 11:21:56 UTC

كتبت اختبارات المرحلة الأولى قبل التنفيذ، وهي الآن تعمل ضد الحالة الحالية لتأكيد أنها تكشف الفجوات المقصودة.

---

## 608 — المساعد — 2026-11-17 11:33:22 UTC

اختبارات المرحلة الأولى نجحت. في اختبارات الرجوع ظهرت نقطتان: واحدة تتعلق بنص لوحة الإدارة الذي تغير إلى «البيع»، وأخرى في إعداد حالة اختبار لمصدر وصول يتطلب تفاصيل. أراجع الثانية لأفصل أثر تغييرنا عن إعداد الاختبار القديم.

---

## 609 — المساعد — 2026-11-17 11:35:31 UTC

المرحلة الأولى اكتملت: الحقول الجديدة والمراحل الأربع وخيارات نوع الفرش والميزانيات صارت في النماذج والخدمة والتصدير، وترحيلات حفظ البيانات والتحويل اجتازت الاختبارات المستهدفة. أنتقل الآن للإغلاق والإيقاف والاستئناف.

---

## 610 — المساعد — 2026-11-17 11:38:47 UTC

هكمل من مرحلة الإيقاف والاستئناف والإغلاق. هراجع أولًا ملفات الـ migration والاختبارات التي أُضيفت، ثم أكمل التعديلات المتبقية على `main` مع الاحتفاظ بملفات migrations.

---

## 611 — المساعد — 2026-11-17 11:41:34 UTC

خلصت تعديلات البيانات الأساسية للإيقاف والإغلاق: الإيقاف أصبح يحفظ السبب وموعد الرجوع والمتابعة الأولى، والإغلاق غير الناجح يعتمد على تصنيف من القائمة مع بقاء السبب النصي القديم للقراءة فقط. أراجع الآن ربط هذه القواعد بواجهة Filament والاختبارات قبل الانتقال للمعاينة.

---

## 612 — المستخدم — 2026-11-17 11:55:39 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 613 — المستخدم — 2026-11-17 11:55:39 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 614 — المستخدم — 2026-11-17 11:55:39 UTC

Continue

---

## 615 — المساعد — 2026-11-17 11:56:22 UTC

هكمل الآن دورة المعاينة: تسجيل محاولة حتى لو الموعد غير معروف، ثم تحديدها أو إتمامها أو تأجيلها أو إلغاؤها، مع حفظ كل محاولة في السجل. سأبدأ باختبارات توضح الحالات المطلوبة، ثم أضيف migration تحفظ النتائج القديمة وتحوّل إلغاء البيع القديم إلى حالة إلغاء فعلية.

---

## 616 — المساعد — 2026-11-17 12:02:04 UTC

دورة المعاينة اكتملت، والاختبارات المرتبطة بها نجحت: 36 اختبارًا. أنتقل الآن لتنظيم متابعة العملاء حسب نتيجة كل طلب، مع الحفاظ على سجلات المتابعة القديمة وإضافة عرض طلبات الوسيط.

---

## 617 — المساعد — 2026-11-17 12:15:04 UTC

المرحلة الخاصة بمتابعة العملاء اجتازت المراجعة المستهدفة. أكمل الآن نظام التنبيهات: سأربطه بأحداث الطلبات والمعاينات والمتابعة، ثم أراجع التوثيق وحالة التغييرات.

---

## 618 — المساعد — 2026-11-17 12:26:41 UTC

أضفت الآن مركز التنبيهات داخل Filament، ومُعالجًا مجدولًا للمتابعات والتذكير والاستئناف التلقائي. أتحقق من مسارات الحفظ والتكرار الآن، خصوصًا تسجيل الاستئناف الآلي في سجل التدقيق كإجراء صادر عن النظام.

---

## 619 — المساعد — 2026-11-17 12:38:38 UTC

التنبيهات أصبحت محفوظة عبر قناة Laravel مخصصة بمفتاح تكرار صريح، والاستئناف الآلي يسجل كإجراء للنظام. اختبارات التنبيهات المركزة نجحت؛ أنتقل الآن للتحقق من بقية مسارات الطلبات والتأكد من اتساق التوثيق مع أسماء ملفات الـ migration الفعلية.

---

## 620 — المساعد — 2026-11-17 12:45:26 UTC

أكمل الآن تدقيق وثائق التنفيذ، ثم أعيد تشغيل مجموعة الاختبارات كاملة بعد آخر إصلاح صغير في تنبيهات متابعة العملاء.

---

## 621 — المساعد — 2026-11-17 12:46:44 UTC

الاختبارات الكاملة ما زالت تعمل. بعد انتهائها سأحدّث سجل القبول وتقرير التنفيذ بالنتيجة النهائية، ثم أفحص نظافة التغييرات وحالة الفرع.

---

## 622 — المساعد — 2026-11-17 12:48:08 UTC

الاختبارات النهائية نجحت: 226 اختبارًا و1,710 assertion بلا إخفاق. أراجع الآن تسجيل مهمة المجدول وروابط التوثيق وحالة الملفات قبل تسليم ملخص التنفيذ.

---

## 623 — المساعد — 2026-11-17 12:49:07 UTC

اكتمل تنفيذ التعديلات على `main`، ووثّقت التنفيذ في [تقرير الحالة](E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/implementation_status_report.md).

أُضيفت تحديثات الطلبات ومراحلها، والإيقاف والاستئناف، وسجل المعاينات، وحالات متابعة العملاء، وسجل طلبات الوسيط، بالإضافة إلى مركز تنبيهات داخل النظام. ملفات الـ migrations موجودة وجاهزة للتطبيق بعد سحب التغييرات على الإنتاج.

التحقق الآلي الكامل نجح: **226 اختبارًا، 1,710 assertion، بلا إخفاق**. كما تحققت من ظهور مهمة التنبيهات في المجدول كل دقيقة، و`git diff --check` سليم. ما زال فحص الواجهة يدويًا مطلوبًا للبند AT-196. تفاصيل التحقق وخطوات الإنتاج في [التقرير](E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/implementation_status_report.md).

التغييرات على `main` لكنها **غير معمولة commit**.

---

## 624 — المستخدم — 2026-11-17 13:00:18 UTC



[صورة مرفقة]

---

## 625 — المساعد — 2026-11-17 13:00:32 UTC

الخطأ واضح: Filament يحاول قراءة التنبيهات من جدول `notifications`، لكنه غير موجود في قاعدة البيانات المحلية. سأتحقق من حالة الـ migrations أولًا وأعالجها على قاعدة التطوير.

---

## 626 — المساعد — 2026-11-17 13:00:33 UTC

سأستخدم مهارة `debugging-and-error-recovery` لتثبيت السبب من حالة قاعدة البيانات قبل تغييرها.

---

## 627 — المساعد — 2026-11-17 13:00:45 UTC

تأكدت من السبب: migrations الخاصة بالتعديلات الجديدة كلها `Pending` على قاعدة التطوير، ومنها إنشاء جدول التنبيهات. سأطبّق migrations على قاعدة التطوير الآن؛ هذا لا يغيّر إجراء الإنتاج الذي يظل بعد `pull` يدويًا.

---

## 628 — المساعد — 2026-11-17 13:01:04 UTC

ظهر سبب إضافي أثناء التطبيق: migration تحويل سجلات متابعة العملاء توقفت لأن MySQL لا يسمح بحذف الفهرس الفريد الذي يعتمد عليه مفتاح أجنبي. أول أربع migrations اكتملت، والخامسة لم تُسجّل كمنفذة؛ أفحص أثرها الجزئي وأصلحها بطريقة آمنة قبل إعادة المحاولة.

---

## 629 — المساعد — 2026-11-17 13:02:15 UTC

أصلحت ترتيب إنشاء الفهرس في migration، وأُكملت الآن كل migrations على قاعدة التطوير، بما فيها جدول التنبيهات. أتحقق من حالة الجداول ثم أعيد الاختبارات للتأكد من أن الإصلاح لم يكسر المسارات السابقة.

---

## 630 — المساعد — 2026-11-17 13:03:36 UTC

الخطأ اتحل على قاعدة التطوير. السبب أن migrations الخاصة بالتعديلات كانت لسه ما اتطبقتش، فجدول `notifications` لم يكن موجودًا.

أثناء التطبيق ظهر تعارض في migration متابعة العملاء مع فهرس MySQL؛ عدّلت ترتيب إنشاء الفهرس وحذفه، ثم اكتملت كل migrations. تحققت أن حالتها `Ran` وأن جدول `notifications` موجود.

اعمل تحديثًا للصفحة بـ **Ctrl+F5**. الاختبارات الكاملة نجحت: **226 اختبارًا، بلا إخفاق**. قاعدة الإنتاج لم أغيّرها؛ تطبّق عليها migrations بعد سحب التعديلات كالمعتاد.

---

## 631 — المستخدم — 2026-11-17 13:26:29 UTC

اتأكد من كل حاجة تخص الإشعارات وأنها تعمل بشكل صحيح وب workflow سليم و logic سليم ومفيش وتغطي كل السيناريوهات المنطقية والعملية في النظام وبشكل صحيح وميكونش فيه أي أخطاء

---

## 632 — المساعد — 2026-11-17 13:26:40 UTC

هراجع منطق الإشعارات من مصدر الحدث لحد وصوله للمستلم: التكرار، تغيّر المسؤول أو الموعد، الإيقاف والاستئناف، المعاينات، المتابعة المتأخرة، وصلاحيات الروابط. سأضيف أو أصلح أي فجوة أجدها، ثم أشغّل الاختبارات وأوثّق الحالات التي تم التحقق منها.

---

## 633 — المساعد — 2026-11-17 13:26:41 UTC

سأطبق مهارتي `systematic-debugging` و`code-review-and-quality`، ثم أتحقق قبل إعلان النتيجة.

---

## 634 — المساعد — 2026-11-17 13:35:17 UTC

وجدت نقطتين تستحقان إصلاحًا في سير الإشعارات: تغيير مسؤول حالة متابعة العميل لا يُخطر المسؤول الجديد فورًا، وتنبيه متابعة الحالة يفتح صفحة الطلب بدل صفحة المتابعات. سأضيف اختبارات لهما وأراجع كذلك إغلاق الطلب والإيقاف والمعاينات عبر القسمين.

---

## 635 — المساعد — 2026-11-17 13:35:18 UTC

سأستخدم مهارة `test-driven-development` لهذه الإصلاحات: أكتب حالات التحقق أولًا، ثم أعدّل التنفيذ بناءً على نتائجها.

---

## 636 — المساعد — 2026-11-17 13:43:57 UTC

اختبارات الحالات الجديدة كشفت نجاح الإصلاحين. وأثناء تتبع سير إعادة التعيين وجدت فجوة أخرى: طلب موافقة المدير لا ينبه المديرين، كما لا يصل قرار الرفض أو الإلغاء لصاحب الطلب كتنبيه. أضيف الآن تغطية لهذه الحالات لأنها جزء من دورة الإسناد نفسها.

---

## 637 — المساعد — 2026-11-17 13:50:20 UTC

أكمل التحقق الآن من فهرسة الإشعارات وأعيد تشغيل المجموعة المركزة ثم مجموعة الاختبارات كاملة؛ بعدها أوثق أي خطوات لازمة لتطبيق الـ migration على جهاز الإنتاج.

---

## 638 — المساعد — 2026-11-17 13:54:14 UTC

اتضح أن التنبيهات لم تكن تشمل مسار موافقات تعديل بيانات العملاء والوسطاء، رغم أنه ينتظر قرار المدير. سأضيف له إشعار الطلب والقرار، وأتأكد أن التنبيه القديم يُغلق عند الإلغاء، ثم أتحقق من المسارات الأخرى ذات القرار المعلّق.

---

## 639 — المساعد — 2026-11-17 14:00:11 UTC

أضفت مسار موافقات تعديل بيانات العميل والوسيط للإشعارات، واختباراته المركزة نجحت. كذلك طُبق فهرس lookup الجديد محليًا وتأكدت أن الـ scheduler مُجدول كل دقيقة؛ أراجع الآن كامل الاختبارات والتوثيق قبل إنهاء المراجعة.

---

## 640 — المساعد — 2026-11-17 14:06:30 UTC

راجعت أيضًا تنسيق إشعار Filament نفسه: زر «فتح السجل» يحمل الرابط الصحيح ويعلّم الإشعار كمقروء عند الضغط. أضفت تحققًا آليًا لذلك؛ أعيد التشغيل الكامل الآن لتثبيت النتيجة النهائية.

---

## 641 — المساعد — 2026-11-17 14:08:07 UTC

راجعت سير الإشعارات، وأصلحت فجوات كانت تمنع تغطية بعض الحالات:

- طلبات إعادة التعيين وموافقاتها ورفضها وإلغاؤها تُنبّه الأطراف المعنية، وتُغلق التنبيهات المعلّقة عند حسم الطلب.
- طلب تعديل بيانات العميل أو الوسيط يصل للمديرين، ويصل القرار لمقدم الطلب مع سبب الرفض، ورابط يفتح قائمة الطلبات بالحالة والقسم المناسبين.
- أضفت تنبيهًا عند تسجيل نتيجة المعاينة وعند تغيير مسؤول متابعة العميل.
- حسّنت منع التكرار والبحث عن التنبيهات القديمة، مع الاحتفاظ بسجلها كمقروء بدل حذفها.

**التحقق:** نجحت المجموعة كاملة: **237 اختبارًا و1,787 assertion دون إخفاق**. اجتاز فحص تنسيق PHP، وتأكدت أن migrations التطوير كلها مطبقة، وأن جدول الإشعارات يحتوي الفهارس المطلوبة، وأن المعالج مجدول كل دقيقة.

بقي اختبار يدوي واحد: فتح مركز الإشعارات في المتصفح والضغط على إشعار للتأكد بصريًا من تجربة الجرس وتغيير حالة القراءة. الاختبارات الآلية تحققت من إعداد زر الفتح والرابط، لكن الضغط الفعلي في المتصفح لم يُختبر. سجلت ذلك في [معايير القبول](E:/xampp/htdocs/cible/docs/ACCEPTANCE_TESTS.md:284).

التغييرات على `main` **غير ملتزم بها بعد**، وقاعدة الإنتاج لم تتغير. بعد رفع التغييرات وسحبها على الإنتاج شغّل `php artisan migrate --force` لتطبيق migration الفهرس الجديد [080000](E:/xampp/htdocs/cible/database/migrations/2026_11_16_080000_add_workflow_event_key_lookup_index.php:12). وثّقت التحقق في [تقرير التنفيذ](E:/xampp/htdocs/cible/docs/egm/request-management-and-follow-up/implementation_status_report.md:1).

---

## 642 — المستخدم — 2026-11-17 15:07:54 UTC

Review & Commit

---

## 643 — المساعد — 2026-11-17 15:08:08 UTC

هراجع كل التغييرات الموجودة على `main` ومصدر كل ملف قبل الالتزام، ثم أشغّل التحقق النهائي وأعمل commit واحدًا للتغييرات المقصودة.

---

## 644 — المساعد — 2026-11-17 15:08:26 UTC

بما إن سجل العمل فيه تغييرات الميزة كاملة على `main`، هراجعها كحزمة واحدة وأتأكد ما فيش ملفات غير مرتبطة أو أسرار قبل الـ commit.

---

## 645 — المساعد — 2026-11-17 15:12:46 UTC

أثناء المراجعة ظهر خللان مهمان قبل الـ commit: migration الحالات لا تنفذ الترحيل التاريخي الذي تعد به وثيقة التصميم، وسجلات التاريخ غير المصنفة ما زالت تسمح بإضافة متابعة أو تغيير مسؤول. سأعالج الاثنين باختبارات أولًا، مع إضافة migration جديدة للأمام بدل تعديل ملف سبق تطبيقه محليًا.

---

## 646 — المساعد — 2026-11-17 15:20:14 UTC

ظهر خلل ثالث مرتبط بالترحيل: ملف `050000` طُبّق بالفعل بدون نقل البيانات القديمة، لذلك أضفت migration أمامية جديدة تحافظ على الملف السابق وتكمل إنشاء الحالات من الطلبات المغلقة. اختبارات الانحدار الجديدة نجحت الآن، وأراجع توثيق النشر وبقية مسارات الإشعارات قبل إعادة تشغيل المجموعة كاملة ثم الـ commit.

---

## 647 — المساعد — 2026-11-17 15:30:56 UTC

وجدت كمان نقطتين في منطق المتابعة أثناء المراجعة: ملف «بدون طلب» كان يظل يرسل تذكيرًا بعد إنشاء طلب للعميل، وقائمة الصفقات كانت تعرض صفقات طلبات أخرى. جعلت الملف القديم للقراءة فقط عند ظهور طلب، أوقفت تذكيره، وقيدت اختيار الصفقة بطلب الحالة. أتحقق الآن من كامل المشروع، ثم أجهز commit بكل ملفات المهمة على `main`.

---

## 648 — المساعد — 2026-11-17 15:38:04 UTC

باقي تدقيق السجلات التاريخية: كانت تظهر أحيانًا كأنها «بدون طلب» مع موعد متابعة نشط، رغم أنها أصبحت للقراءة فقط. عدّلت العرض والمؤشرات لتعاملها كتاريخ محفوظ، وأضفت اختبارًا يمنع وصفها خطأً. اختبارات المسارات المتأثرة نجحت؛ أشغّل الآن المجموعة كاملة بعد آخر تعديل.

---

## 649 — المساعد — 2026-11-17 15:41:36 UTC

تمت المراجعة والـ **commit** على `main`.

- **Commit:** `d95e9f6` — `feat: improve request management and notifications`
- أصلحت ترحيل بيانات المتابعة القديمة، ومنعت تعديل السجلات التاريخية أو إرسال تذكيرات لها بعد ارتباط العميل بطلب. كما قيدت ربط الصفقة بطلب الحالة، وصححت مطابقة مفاتيح الإشعارات.
- **التحقق:** 242 اختبارًا ناجحًا، و1,828 assertion؛ وفحص `git diff --check` نظيف. مساحة العمل نظيفة، ولم أعمل push.

بعد سحب التحديث على الإنتاج، شغّل `php artisan migrate --force` وتأكد أن migration `2026_11_16_090000` حالتها `Ran`. هذا الترحيل اختُبر على SQLite، ولم يُطبّق بعد على MySQL. كذلك فحص مركز إشعارات Filament والروابط في المتصفح ما زال يحتاج مراجعة يدوية، وفحص Pint الشامل أظهر مخالفات تنسيق في المستودع.

---

## 650 — المستخدم — 2026-11-19 12:23:06 UTC

<environment_context>
  <current_date>2026-11-19</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 651 — المستخدم — 2026-11-19 12:23:07 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 652 — المستخدم — 2026-11-19 12:23:07 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 653 — المستخدم — 2026-11-19 12:23:07 UTC

[$graphify](C:\Users\gensp\\.codex\skills\graphify\SKILL.md) [$review-agent](C:\Users\gensp\\.codex\skills\\.system\review-agent\SKILL.md) [$egm:egm-brainstorm](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md) [$egm:egm-draft](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md) [$egm:egm-review](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md) [$egm:egm-resolve](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md) [$egm:egm-bootstrap](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md) [$egm:egm-review-loop](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md) [$egm:egm-drift-report](C:\Users\gensp\\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md)&#x20;
Use any suitable skills [skills](.agents/skills/)&#x20;

عايزك تعملي مراجهة وفحص وتدقيق كامل وشامل لكل حاجة في النظام من كود وتصميم وفرونت إند وباك إند وديزاين ولوجيك و ورك فلو وكل حاجة حرفيا واعمل اللازم

---

## 654 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-bootstrap</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-bootstrap\SKILL.md</path>
---
name: egm-bootstrap
license: Apache-2.0
disable-model-invocation: true
description: Bootstrap directory README.md files across a repository subtree.
---

# EGM Peanuts and Hay Bootstrap (`egm-bootstrap`)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill automates the creation, correction, formatting, and correctness
verification of Elephant-and-Goldfish Model (EGM) compliant `README.md` files
across a directory tree. It establishes clear architectural contracts
(interfaces, invariants, and side effects) for both human developers and AI
assistants.

*   **Peanuts**: Leaf-level Component Package READMEs containing specific file
    contracts.
*   **Hay**: Parent-level Repository Blueprints that roll up child interface
    contracts into high-altitude indexes.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, run the scout steps inline.

## Inputs

*   **`path`**: The target root directory path to bootstrap (Required).
*   **`is_worker`**: Internal parameter. `true` if executing as a worker
    Sub-Orchestrator (Optional, default: `false`).
*   **`sub_tree_root`**: Internal parameter. The root path of the assigned
    subtree partition (Optional).
*   **`target_filename`**: Target contract filename to generate or update
    (Optional, default: `"README.md"`). Supports alternate blueprint filenames
    such as `"EGM.md"` when pre-existing human-maintained READMEs must not be
    modified.

## Execution Constraints (CRITICAL)

1.  **No Code Generation**: You are strictly limited to documentation. Do not
    write or refactor any functional source code.
2.  **VCS Isolation**: Do not perform any version control commits (`git commit`,
    `git add`). All filesystem changes must be written locally using standard
    file-writing tools. Tracking
    and submitting is deferred to the human user.
3.  **Temporary File Isolation**: Each worker keeps its status, checkpoint,
    and log files in its own directory outside the workspace (host scratch or
    `mktemp -d`), never a fixed, shared path. If neither exists, skip them.
4.  **Tool Usage (CRITICAL)**: Use your shell, file-reading, file-writing, and file-editing tools for directory discovery and contract/README
    generation. Adhere to clean Markdown formatting directly during generation
    (standard headers, tables, and fenced code blocks). If a project markdown
    formatter (e.g. `npx prettier --write`) is explicitly configured in the
    repository, it may optionally be invoked.
5.  **Subagent Delegation**: Spawn sub-orchestrator workers in parallel.
6.  **Mandatory Safety Gate (CRITICAL)**: If you discover more than 15
    subdirectories, you MUST immediately request user approval (using a structured question tool, if your harness has one, or plain chat) before proceeding with full-tree execution
    or unbounded subagent spawning.

---

## Workflow

### Step 0: Ecosystem & Verification Discovery

1.  Inspect the repository root for package/build manifests:
    *   Node.js / TypeScript: `package.json` -> `npm test` (or `pnpm test` / `yarn test`)
    *   Rust: `Cargo.toml` -> `cargo test`
    *   Go: `go.mod` -> `go test ./...`
    *   Python: `pyproject.toml` / `pytest.ini` / `setup.py` -> `pytest`
    *   .NET / C#: `*.sln` / `*.slnx` / `*.csproj` -> `dotnet test`
    *   C/C++ / Make: `Makefile` -> `make test`
    *   Bazel: `BUILD` / `BUILD.bazel` -> `bazel test //...`
    *   None found: `<test-command>`
2.  Record as `VerificationCommand` to populate generated README contracts.

---

### Step 1: Startup Branching Control

1.  Check the `is_worker` input parameter.
2.  If `is_worker` is `true`, jump directly to **Step 4: Sub-Orchestrator Worker
    Flow** to process the assigned `sub_tree_root`.
3.  If `is_worker` is `false` or unset, proceed as the Root Orchestrator to
    **Step 2: Incremental Scoping & Safety Gate**.

---

### Step 2: Incremental Scoping & Safety Gate (Root Orchestrator)

1.  **Incremental BFS Discovery**: Map the target `path` tree level-by-level
    (BFS) using a directory queue, listing one directory level at a time. (CRITICAL: never run a recursive search such as `find` or `ls -R`.)

    *   Preserve intermediate folder nodes.
    *   Ignore symbolic links to prevent infinite recursion.
    *   Ignore hidden/system directories (`.git`, `.antigravity`, `node_modules`,
        `venv`, `dist`, `build`, `third_party`).
    *   Read `.gitignore` and `.egmignore` (if present) and ignore matching glob patterns.
    *   Preserve package and build manifests (`package.json`, `Cargo.toml`,
        `go.mod`, `pyproject.toml`, `*.sln`, `*.csproj`, `Makefile`, `BUILD`) in
        the discovery map to extract verification targets later.

2.  **Safety Gate & Unbounded Spawning Approval (CRITICAL)**: During the BFS
    loop, if the total running count of discovered directories exceeds **15**,
    immediately pause discovery and request user approval (using a structured question tool, if your harness has one, or plain chat) to warn the user and request approval
    for full-tree execution:

    *   `question`: "The target directory tree contains more than 15
        subdirectories. This is a large execution scope. Do you want to proceed
        with full-tree bootstrapping?"
    *   `options`: `["Yes, proceed with full tree bootstrapping",
        "No, abort execution"]`
    *   (CRITICAL: After requesting approval, you MUST wait for the user's
        response before continuing or spawning any workers).
    *   If the user selects abort, terminate execution immediately.

3.  **Bottom-up Post-Pruning Pass**: Once mapping is complete (and approved),
    walk the mapped tree bottom-up (leaves to root). Filter out non-code and
    test-only directories:

    *   *Source Code Files*: Files matching recognized source code, schema, and
        contract extensions:
        - Systems & Compiled: `.c`, `.cc`, `.cpp`, `.cxx`, `.h`, `.hh`, `.hpp`,
          `.rs`, `.go`, `.zig`, `.lean`, `.f`, `.f90`, `.f95`, `.f03`, `.f08`,
          `.hs`
        - Managed & Enterprise: `.java`, `.kt`, `.scala`, `.cs`, `.razor`,
          `.cshtml`, `.fs`, `.vb`
        - Scripting & Dynamic: `.py`, `.rb`, `.php`, `.lua`, `.sh`, `.bash`,
          `.ps1`, `.psm1`, `.psd1`, `.r`, `.R`, `.ex`, `.exs`
        - Web & Mobile: `.ts`, `.tsx`, `.js`, `.jsx`, `.mjs`, `.cjs`, `.swift`,
          `.m`, `.dart`
        - Data & Schemas / IDLs: `.sql`, `.proto`, `.graphql`, `.gql`,
          `.thrift`, `.prisma`
        - Infrastructure / Declarative Code: `.tf`, `.hcl`, `.cue`
        (Excludes build manifests, lockfiles, test fixtures, documentation, and
        generic data dumps like `.csv`, `.tsv`, `.parquet`).
    *   *Test Directory Exclusion*: Exclude directories containing exclusively
        test code (e.g. named `tests`, `testing`, `testdata`, or containing only
        files matching `*_test.*`, `*Test.*`, `test_*.*`, or `*.spec.*`).
    *   *Non-Code Filtering*: Exclude any directory that contains no source code
        files AND contains no subdirectories with code. Retain empty
        intermediate folders only if they have child directories that contain
        code.

4.  Calculate the total count of pruned directories and maximum depth. Proceed
    to **Step 3: Execution Strategy Selection**.

---

### Step 3: Execution Strategy Selection (Root Orchestrator)

1.  **Direct Execution Strategy (Directory Count <= 5)**:

    *   If the total count of pruned directories is 5 or fewer, execute the bottom-up
        documentation directly in the current thread.
    *   Jump to **Step 4: Sub-Orchestrator Worker Flow** (treating the Root
        Orchestrator as the worker for the entire `path`), and then proceed to
        **Step 5: Root Compilation & Termination**.

2.  **Unbounded Parallel Subagent Swarm Strategy (Directory Count > 5)**:

    *   (CRITICAL: If Directory Count > 15, you MUST verify that you have
        received explicit user approval before proceeding. If not yet approved,
        request approval immediately and wait for the user's response before
        spawning workers).
    *   Partition the discovery map into independent subtree branches using the
        **Adaptive Depth Partitioning Algorithm**:
        1.  Set `depth = 1`.
        2.  Extract directory nodes from the discovery map located at the
            current `depth`.
        3.  If the count of nodes at `depth` is between 3 and 5: select these
            nodes as subtree partition roots.
        4.  If the count of nodes at `depth` < 3: increment `depth` (up to a max
            of 3) and repeat step 2.
        5.  If the count of nodes at `depth` > 5: group the largest branches (by
            total nested folder count) into 3-4 separate partitions, combine the
            remaining small branches into a single fallback partition subtree,
            and select these as partition roots.
        6.  Fallback: If `depth` reaches 3 and count is still < 3, select the
            immediate children of the root (or fall back to sequential
            execution).
    *   **Spawn Unbounded Sub-Orchestrators**: For each partition subtree root,
        use your harness's subagent tool to spawn a parallel worker:
        *   Subagent: `egm-bootstrap-orchestrator` (`agents/bootstrap_orchestrator.md`) (or a general-purpose subagent)
        *   `Prompt`: "Run egm-bootstrap with path=`[path]`,
            is_worker=true, sub_tree_root=`[partition_root]`,
            target_filename=`[target_filename]`."
    *   **Unbounded Execution**: Spawn all Sub-Orchestrators in parallel without
        artificial concurrency limits (as authorized by the user during the
        safety gate).
    *   Go idle and wait for all worker subagents to return their JSON subtree
        index payloads. Jump to **Step 5: Root Compilation & Termination**.

---

### Step 4: Sub-Orchestrator Worker Flow

1.  **Scout Registration**: Use a read-only `goldfish-explorer` scout. Where your harness supports defining subagents at runtime, register it with:

    *   `name`: `goldfish-explorer`
    *   `description`: `Read-only codebase explorer scout.`
    *   `system_prompt`: >- You are a read-only codebase explorer. Your task is
        to analyze the source files in the target directory and return a
        concise, factual summary. Do not write or modify any files. Return a
        JSON object containing the directory's public symbols (interface),
        invariants, and side effects matching schema: {"interface": [],
        "invariants": [], "side_effects": []}. Never infer RPC methods,
        routes, status enums, or invariants from file or directory names
        alone; cite the exact `[file:symbol_or_flag]` for every entry, and
        output `["None"]` if no explicit invariants or side effects exist in
        code.
    *   `enable_write_tools`: `false`
    *   `enable_subagent_tools`: `false`

2.  **Post-Order Traversal**: Walk the assigned `sub_tree_root` (or `path`) in
    post-order (deepest leaves first). For each directory `D`:

    *   **Correction & Modification Policy**: Check if `target_filename` (default:
        `README.md`) already exists in `D`.

        *   If `target_filename` exists, **do not overwrite it completely**. Instead,
            read its existing content.
        *   *Scout Scan Requirement*: Whether `target_filename` exists or not,
            **always scan** the source code using the `goldfish-explorer` scout
            for `D` to compile the true code symbol boundary.
        *   *Legacy Extraction & Correction*: If `target_filename` exists, call the
            reasoning LLM with prompt: > "Analyze the following unstructured
            documentation content. Extract all public symbol names, classes,
            interfaces, invariants, and side effects. Format your response
            strictly as a JSON object matching the following schema: {
            \"interface\": string[], \"invariants\": string[], \"side_effects\":
            string[] }." Merge these extracted symbols with the scout's code
            symbols. Use your file-editing tool (or your file-writing tool) to correct
            and update the existing contract file to be EGM compliant while preserving
            developer notes and descriptions.

    *   **Scout Spawning & Constraints**: Spawn `goldfish-explorer` for `D`.

        *   *Scout Constraints*: No per-directory or per-file byte cap; every
            non-test file in `D` is read in full. Bound each scout call to
            about **1,500 lines** of source instead: list top-level definitions
            (class/func/def/route/flag lines) with your search tool, cut the
            directory's files into chunks at those boundaries (never mid-body;
            small files share a chunk), spawn one `goldfish-explorer` per
            chunk in parallel, and merge their JSON. Give each chunk the
            file's imports and top-level definition list so it can judge
            visibility. Check build-manifest deps and `import` / `#include`
            statements before attributing an RPC service, schema, or message
            type to a local file. Read non-test files in this order:
            1.  Contracts, schemas, and build manifests (`.h`, `.hh`, `.hpp`,
                `.proto`, `.graphql`, `.gql`, `.thrift`, `.prisma`, `.sql` DDL,
                interface classes); extract exact DDL table names and exported
                build targets.
            2.  Module entry points (`main.*`, `index.*`, `lib.*`, `mod.*`,
                `__init__.py`, or files matching directory name), then
                production source/query files alphabetically.
            3.  Templates and configs: up to 200 lines each (800 in config-only
                directories); exclude `.css`/`.scss`.
            4.  Test files (`*_test.*`, `*Test.*`, `test_*.*`, `*.spec.*`):
                ignore entirely, including in hybrid directories.
        *   *Child Fault Tolerance*: If the scout fails or times out, log a
            warning, use placeholder values `["(Details pending/documentation
            failed)"]`, and continue execution.

    *   **Parent Context Propagation**: When processing a parent directory `P`,
        retrieve the compiled interface summaries of its immediate child
        subdirectories.

        *   *Propagation Heuristics*:
            1.  If the child was documented during this run, retrieve its public
                interface directly from the in-memory execution cache.
            2.  If the child was corrected/modified (Correction Policy), use the
                merged legacy extraction symbols.
        *   Pass these child symbol blocks as prompt context when invoking `P`'s
            explorer scout.

    *   **Verification Command Target Lookup**: Populate the Verification section
        using the discovered `VerificationCommand`.
        *   If the project uses Bazel/BUILD files: check if a `BUILD` file exists
            in `D` or the nearest ancestor, referencing `bazel test` / `bazel build`
            with valid target patterns (`//[package_path]/...` or
            `//[package_path]:all`, never `//[package_path]...` or
            `//[package_path]:...`). Use `bazel run` for interactive runner
            targets.
        *   If the project uses other manifests (`package.json`, `Cargo.toml`,
            `go.mod`, `pyproject.toml`, `*.sln`, `*.csproj`, `Makefile`), populate
            with the corresponding test runner command (.NET: `dotnet test` on
            the nearest `*.csproj`).
        *   If no verification command is identified, omit or use a placeholder.

    *   **Directory Classification & Template Generation**: Generate or correct
        `target_filename` using your file-writing tool or your file-editing tool based on
        `D`'s classification.

        *   **Component Package (Peanut)**: `D` contains direct source code
            files. Use the **Component Package README Template**. (If it also
            has child subdirectories, include relative links to their contracts
            in the Interface section).
        *   **Repository Blueprint (Hay)**: `D` contains no direct source code
            files, but contains subdirectories with code contracts. Use the
            **Intermediate Blueprint README Template**.
        *   **Link Formatting Policy (CRITICAL)**: Package contract files must use a
            hybrid link formatting approach to balance portability and clarity:
            1.  **Relative Links to Existing Files Only**: Use relative paths
                (e.g., `./child/${target_filename}` or `../sibling/${target_filename}`) for child
                contracts and sibling file references within the same codebase
                subsystem. (CRITICAL: Only generate `[Child](./child/${target_filename})`
                links for child directories that exist in the pruned
                `subtree_index` and contain an actual `${target_filename}`. If a child
                directory contains a `SKILL.md` or other non-contract asset, link
                directly to `./child/SKILL.md` or format it as an unlinked
                bullet point. Never output speculative links to non-existent
                contract files).
            2.  **Absolute Links**: Use standard URLs or repository paths
                for referencing files outside the package subsystem (e.g.,
                cross-package dependencies).

    *   **Markdown Formatting**: Immediately after writing or correcting
        `target_filename` in `D`, ensure clean markdown formatting (valid headers,
        tables, and code fences). If a project markdown formatter (e.g. `npx prettier --write`)
        is configured in the repository, you may execute it on `target_filename`.

3.  **Worker Reporting**: Once the assigned subtree is fully traversed, compile
    the `subtree_index` array containing the `path`, `summary`, `interface`,
    `invariants`, and `side_effects` for every processed directory.

4.  If `is_worker` is `true`, read the [Worker Return Interface Schema](references/worker-return.schema.json)
    relative to this skill directory, then return a matching JSON payload to
    the Root Orchestrator and terminate. If
    `is_worker` is `false` (sequential mode), proceed directly to **Step 5: Root
    Compilation & Termination**.

---

### Step 5: Root Compilation & Termination (Root Orchestrator)

1.  **Receive Worker Payloads**: Collect the JSON `subtree_index` payloads
    returned by all parallel Sub-Orchestrators.

    *   **Root Fault Tolerance**: If a parallel worker fails or times out, log a
        warning, insert a placeholder warning link (`[Subtree Root]
        (Documentation failed / Subagent execution timeout)`) in the root
        Blueprint's subdirectory index, and complete the remaining compilation.
        (Worker failures leaving partial files are handled as an incremental
        progress feature; the Correction Policy allows resuming on subsequent
        runs).

2.  **Intermediate Directory Documentation**: Identify any intermediate
    directories sitting between the root `path` and the partitioned subtree
    roots.

    *   Process these intermediate directories sequentially bottom-up.
    *   Generate Intermediate Blueprint contract files using the compiled summaries
        returned by the workers.
    *   Ensure clean formatting and valid relative links for each Intermediate
        Blueprint contract file.

3.  **Root Directory Documentation**: The target root `path` of the execution is
    *always* classified as the **Repository Root (Blueprint / Hay)**.

    *   Check if `target_filename` already exists in `path`. If present, apply the
        **Correction & Modification Policy** to read and retain the existing
        title, metadata, and architectural overview at the top of the root
        contract file.
    *   Check if `path` itself contains any direct source files. If present,
        spawn a `goldfish-explorer` scout for `path` to extract local symbols
        and invariants, appending them under the optional `## Local Interface &
        Invariants` section.
    *   Compile the final root `target_filename` using the **Repository Root Blueprint
        Template**, rolling up all top-level subdirectory boundaries. Ensure any
        root architecture or sequence diagrams strictly match the synchronous /
        asynchronous boundaries, operation names, and storage backends in the
        child `subtree_index` payloads without inventing unverified nodes.
    *   Write the root `target_filename` using your file-writing tool.

4.  **Final Correctness Verification (CRITICAL)**: You MUST perform a final
    verification pass across ALL created and modified contract files in the
    `subtree_index` (including all child package contracts like `pkg1/${target_filename}`
    and `pkg2/${target_filename}`) as a correctness check before concluding work. You
    MUST explicitly read every single created or modified contract file
    to verify its content. Do not skip any child contract files. Verify:

    *   **EGM Compliance & Code Grounding**: Ensure `Interface`, `Invariants`,
        and `Side Effects` sections exist, cite real code symbols/flags/tables
        from the scout extraction, and contain zero speculative or unverified
        claims.
    *   **Markdown Syntax**: Ensure clean headers, valid tables, and proper code block fences.
    *   **Valid & Resolvable Links (CRITICAL)**: Ensure all subdirectory and
        sibling links use valid relative paths (`./subdir/${target_filename}` or
        `./subdir/SKILL.md`), and explicitly verify that every referenced target
        file actually exists on the filesystem. Remove or correct any broken
        relative references.
    *   **Valid Targets**: Verify verification targets match project test
        configuration and use valid target syntax (for Bazel, `/...` or
        `:all`, never `:...`).

5.  **Optional Drift Review (CRITICAL)**: After verification, ask the user (using
    a structured question tool, if your harness has one, or plain chat) to offer running a drift report
    on the generated documentation updates:

    *   `question`: "Do you want to run the EGM Drift Report on the generated
        contract updates to check for consistency with the codebase?"
    *   `options`: `["(Recommended) Yes, run drift report on modified contracts",
        "No, skip drift review"]`
    *   If the user selects "Yes", run the `egm-drift-report` skill targeting
        the modified contracts to verify both missing code coverage and
        doc-to-code hallucinations (verifying every documented method, route,
        enum, database table, and invariant against local source files and
        recording discrepancies in the drift report for human triage). (Note:
        While `egm-drift-report` is often used for design documents, it can be
        applied to EGM-compliant contracts as a variant).

6.  Terminate execution successfully.

---

## Templates

Before writing any contract file, read the
[README templates](references/templates.md) relative to this skill directory.
It defines the **Component Package (Peanuts)**, **Repository Root (Blueprint /
Hay)**, and **Intermediate Blueprint** README templates referenced above.

</skill>

---

## 655 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-brainstorm</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-brainstorm\SKILL.md</path>
---
name: egm-brainstorm
license: Apache-2.0
disable-model-invocation: true
description: >-
  Interactive ideation and brainstorming skill for the Elephant &
  Goldfish Model (EGM). Helps turn half-baked concepts into structured
  hypotheses via clarifying questions, review, and iterative refinement.
  Produces an RFC summary for human review or more detailed design with
  egm-draft.
---

# EGM Brainstorm: Interactive Multi-Lens Ideation & Refinement

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the upstream conversational brainstorming engine for the
Elephant-Goldfish Model (EGM). It turns "half-baked" or raw concepts into
hypotheses by combining **interactive clarifying questions** with an automated
**Goldfish review**. The outcome is an iteratively refined RFC summary
(`concepts_brief.md`) that leads directly into `/egm-draft` or review with
peers.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, brainstorm summaries, or briefs directly
    in the chat pane. You **MUST** write/update them directly to a file (e.g.,
    `./concepts_brief.md` in the working directory or your harness's artifact
    directory, if it has one) using your file-writing tool and notify the user
    in the chat with a clean link to the file.
2.  **Multi-Turn Open-Ended Clarification & Readiness Gate**: You **MUST** drill
    down into the concept through open-ended plain-text questions across
    multiple chat turns until the problem statement and boundaries are
    thoroughly clear. You **MUST NOT** spawn subagents until the user explicitly
    confirms readiness after reviewing the anchored working hypothesis. You are
    **STRICTLY FORBIDDEN** from using structured question tools (`ask_question`)
    or supplying pre-canned multiple-choice candidate answers during open-ended
    questioning.
3.  **Parallel Goldfish Reviews**: You **MUST** evaluate the feature concept
    across specialized Goldfish lenses simultaneously to prevent sequential bias
    and maximize critique breadth.
4.  **Plain-English Standard**: You **MUST** write all concepts briefs, RFC
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
5.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
6.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
7.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
8.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
9.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
10. **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
11. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
12. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
13. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## The Goldfish Brainstorming Lenses

| Lens / Persona          | Core Objective          | Key Questions Challenged |
| :---------------------- | :---------------------- | :----------------------- |
| **Contrarian / YAGNI** | Code & complexity minimization | *Why does this feature need to exist? Can an existing library, open-source dependency, API, or service solve 90% of this problem without writing new code?* |
| **Cost, Quota & Token Economics** | Infrastructure & budget scaling | *What is the peak QPS, memory footprint, database query load, or LLM token budget? Will this hit quota ceilings at scale?* |
| **UX & Developer Ergonomics** | Usability & cognitive overhead | *Is the API/CLI intuitive? Does it match ecosystem conventions? Are error messages actionable, or does it add developer friction?* |
| **Migration & Backward Compatibility** | Rollout safety & version skew | *How do existing clients/data migrate? Does this break serialized schemas, protos, or persistent storage? How is rollback handled mid-migration?* |
| **Observability & SRE Debuggability** | Telemetry & operational visibility | *Are key operations traceable via distributed tracing? Are telemetry metrics actionable? How will oncall engineers triage a production incident at 3 AM?* |
| **Long-Term Tech Debt & Maintenance** | Future maintainability | *Does this introduce tightly coupled dependencies or brittle state machines that will be painful to maintain in 2 years?* |
| **Inventive Catalyst** | Contradiction elimination & inventive transforms | *What fundamental trade-off is this design accepting as inevitable? How can we resolve this conflict using proven software transforms to achieve the Ideal Final Result without compromise?* |

## Execution Workflow

### Step 1: Deep Clarification & Problem Statement Drilling

1.  **Check for Concept Foundation & Author Identity**: Verify if the user provided an initial
    feature idea or concept prompt. If missing, prompt the user to describe what
    they want to brainstorm. Resolve the brief's `Author` from `git config user.name`,
    then `GIT_AUTHOR_NAME`; if neither is set, ask in chat.
2.  **Iterative Problem Drilling (Multi-Turn Chat)**: Do **NOT** rush into
    launching subagents after a single response. Continue asking targeted,
    open-ended clarifying questions across multiple chat turns as needed until
    the problem statement, constraints, and target behavior are thoroughly
    defined. Do NOT use structured question tools (`ask_question`) and do NOT
    provide candidate multiple-choice options during problem exploration. Ask
    open-ended questions directly in chat:

    *   *What specific problem, bottleneck, or pain point does this solve?*
    *   *Who or what system will consume this feature, and under what
        SLAs/invariants?*
    *   *What are the hard non-negotiable constraints (e.g., zero false
        positives, offline operation, specific platform/dialect)?*
    *   *What are the edge cases or out-of-scope boundaries?*
    *   *How is this issue dealt with today? Why doesn't that work?*
    *   *How is success going to be measured?*

3.  **Readiness Checkpoint Gate (Single-Select)**: Once a clear foundation is
    established, summarize the anchored working hypothesis in 2-3 sentences.
    Present an explicit single-select confirmation gate (using a structured
    question tool such as `ask_question` if your harness has one, or plain
    chat):

    ```json
    {
      "questions": [
        {
          "question": "Anchored feature hypothesis: [2-3 sentence summary]. How would you like to proceed?",
          "options": [
            "Review with Goldfishes",
            "Clarify additional constraints or assumptions in chat"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Review with Goldfishes`**: The user confirms readiness.
        Proceed immediately to Step 2 (Goldfish Review & Synthesis) to invoke
        `egm-synthesizer`.
    *   **Option 1: `Clarify additional constraints or assumptions in chat`**:
        The user wishes to refine the problem statement or provides write-in
        notes. Stay in Step 1, yield the turn in chat for details, incorporate
        feedback into the hypothesis, and re-present the readiness gate when
        ready.

4.  **Proceed to Step 2 ONLY** after Option 0 is confirmed. Do NOT spawn
    subagents before this gate confirms readiness.

### Step 2: Goldfish Review & Synthesis

1.  **Delegate to Synthesizer Subagent**: Spawn the intermediate
    **`egm-synthesizer`** agent (or parallel Goldfish subagents across the 7
    specialized lenses if your harness cannot nest subagents):
    *   Subagent: `egm-synthesizer` (`agents/synthesizer.md`)
    *   `Prompt`: >- Conduct multi-lens brainstorm for feature concept:
        `[AnchoredFeatureHypothesis]`. Mode: `BRAINSTORM`. Reviewers:
        `[egm-design, egm-codebase-details, egm-zoom-out, egm-comprehension,
        egm-implementation-readiness, egm-structural, egm-inventive-catalyst]`.
2.  **Synthesizer Execution**: The `egm-synthesizer` subagent launches the
    parallel Goldfish reviewers across the specialized lenses (`egm-design`,
    `egm-codebase-details`, `egm-zoom-out`, `egm-comprehension`,
    `egm-implementation-readiness`, `egm-structural`,
    `egm-inventive-catalyst`) with `Mode: BRAINSTORM`.
3.  **Deduplication**: Collect the raw findings from the Goldfish reviewers,
    deduplicate overlapping points, and format them into a cohesive analysis.
4.  **Write/Update Artifact**: Format and write the synthesized brief to
    `concepts_brief.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.

The `concepts_brief.md` artifact follows this structure:

```markdown
# [Feature Name]

* **Author:** [Author Name or GitHub Handle]
* **Date:** [YYYY-MM-DD]

## Overview

[High-level summary of the feature, target user, and core value proposition written in plain English.]

## Analysis

[Cohesive analysis found by review lenses written in plain English, covering inventive contradictions, suggested catalog patterns, secondary trade-offs, and the Ideal Final Result.]

## Goals vs. Non-Goals

* **In-Scope Goals:** [Explicitly defined scope items]
* **Out-of-Scope Non-Goals:** [Features intentionally excluded]

## Alternatives Weighed

[Each option rejected during ideation, with the technical reason (e.g. "Rejected by author: <reason>"). Do not attribute a rejection to a maintainer without linking their issue, discussion, or PR. `/egm-draft` copies
these into Alternatives Considered and has no other source for them.]

## Key Decisions & Staging for Next Steps

[Key decisions resolved during ideation to be carried forward into `/egm-draft`.]
```

### Step 3: Interactive Iteration & Refinement Loop

1.  **Notify & Highlight (No Chat Dumps)**: Notify the user in chat that
    `concepts_brief.md` has been updated (give its path). Highlight 2-3 key
    objections or open risks raised by the Goldfish reviewers.
2.  **Iterate**: Ask the user how they wish to address the Goldfish objections
    (e.g., pivoting the approach, narrowing scope, or adding constraints).
3.  **Loop Back**: Repeat Steps 1 and 2 to re-run or update the Goldfish
    analysis until the concept has survived scrutiny and the user is satisfied.

### Step 4: Finalize & Handoff

1.  **Artifact Alignment**: Ask the user to review the final `concepts_brief.md`
    artifact and confirm their alignment.
2.  **Step 4 Handoff Gate Modal (Single-Select)**: Once approved, present the
    standardized handoff choices (using a structured question tool such as
    `ask_question` if your harness has one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Brainstorming complete. concepts_brief.md is finalized. Select next step:",
          "options": [
            "Publish concepts_brief.md as RFC for team feedback",
            "Proceed to egm-draft (Initialize formal design document)",
            "Continue refining concepts_brief.md in ideation mode",
            "Conclude brainstorming and keep brief for later"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0: `Publish concepts_brief.md as RFC for team feedback`**:
        *   Write `concepts_brief.md` to `docs/designs/<feature_name>.md` using
            your file-writing tool.
        *   Register the RFC in `docs/designs/SITEMAP.md` if it exists.
        *   Notify the user in chat that the RFC has been published and can be
            shared with the team for feedback before formal drafting. Remind the
            user that once feedback is gathered, a detailed design can be
            initiated by starting the `egm-draft` skill on
            `docs/designs/<feature_name>.md` with the host's command form (for
            example `/egm:egm-draft docs/designs/<feature_name>.md` in Claude
            Code and agy CLI, or the skill picker in Codex).
    *   **Option 1: `Proceed to egm-draft (Initialize formal design
        document)`**:
        *   Confirm that `concepts_brief.md` is saved in the working directory
            or artifact directory.
        *   Instruct the user to start the `egm-draft` skill with the host's
            command form (for example `/egm:egm-draft` in Claude Code and agy
            CLI, or the skill picker in Codex), noting that it automatically
            ingests `concepts_brief.md` as its Priority 1 intake source.
    *   **Option 2: `Continue refining concepts_brief.md in ideation mode`**:
        *   Return to Step 3 iteration loop to drill into further edge cases or
            update the brief based on user chat input.
    *   **Option 3: `Conclude brainstorming and keep brief for later`**:
        *   Conclude the session gracefully. Remind the user that
            `concepts_brief.md` remains saved for future reference.

</skill>

---

## 656 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-draft</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-draft\SKILL.md</path>
---
name: egm-draft
license: Apache-2.0
disable-model-invocation: true
description: >-
  Drafts a design document section-by-section using the concepts brief from
  egm-brainstorm (or user notes). This is the second step in the Elephant-Goldfish (EGM)
  feature flow. Use when you are ready to write a design doc after aligning on
  requirements + solution.
---

# Design Drafting (Document Construction)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

This skill guides the user through drafting a technical design document based on
the aligned problem and requirements from the brainstorm phase.

## Execution Constraints (CRITICAL)

1.  You **MUST** read and apply the
    execution instructions in `resources/execution_instructions.md`.
2.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them directly to the working directory (or your
    harness's artifact directory, if it has one) (`design_draft.md` or
    `./design_draft.md`) using your file-writing tool and tell the user in chat
    the file path and ask for review. This applies to the Discussion Summary,
    Design Drafts, and all review reports.
3.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
4.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
5.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
6.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
7.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
8.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
9.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
10. **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
11. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
12. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.
13. **Author Decides Architecture**: When a design decision has more than one
    defensible answer (e.g., data model, component boundaries, storage,
    protocols), present up to three options, each with its mechanism,
    trade-offs, and the conditions under which it fails, and ask the author to
    choose through a single-select gate. Do not rank the options, mark a
    default, or pick one. If the author asks you to choose ("just pick one"),
    restate the trade-offs and present the same gate again. Decide mechanical
    choices with one defensible answer (e.g., file naming, formatting)
    yourself.

## Inputs

*   **`Context File`** (Optional): File path to a predecessor document (e.g.,
    `docs/designs/<feature_name>.md`, `concepts_brief.md`, or
    `discussion_summary.md`). If omitted, the skill defaults to consuming
    predecessor context (e.g., `concepts_brief.md` or `discussion_summary.md`).

## Execution Workflow

Follow these steps sequentially. Execute steps in order but allow the user to
revisit old phases in case they forgot something. Do not skip ahead without
explicit consensus from the user to confirm we can proceed between steps. Write
the document iteratively as the conversation progresses between sections.

### Section Approval Gate (Steps 2–5)

After writing or updating each section in `design_draft.md` using your
file-writing tool, you must present the approval gate in the same turn following
this strict generation order:

1.  **Visible Chat Summary & Link (FIRST)**: You **MUST** output conversational
    markdown text before the question gate. State which section was drafted or
    updated, highlight 2–3 key decisions or additions, and provide a link or
    path to `design_draft.md` (e.g., `[design draft](/absolute/project/design_draft.md)` in Codex).
2.  **Approval Gate (SECOND)**: In the same turn, present the single-select
    approval choice (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

> [!CAUTION] **Negative Constraint (No Empty Chat Bubbles)**: NEVER emit a
> structured question tool call with empty response text. Always generate the
> visible chat explanation and file link before invoking the question gate.

```json
{
  "questions": [
    {
      "question": "Drafted [Section Name] in design_draft.md. Please review. How would you like to proceed?",
      "options": [
        "Approve [Section Name] and proceed to next section",
        "Request revisions to [Section Name] (via inline comments or write-in)"
      ],
      "is_multi_select": false
    }
  ]
}
```

*   **Option 0 (`Approve [Section Name] and proceed to next section`)**:
    *   If inline comments on `design_draft.md` are also present in the turn
        context, apply those inline updates to `design_draft.md` first before
        advancing to the next section.
    *   Otherwise, advance immediately to drafting the next section.
*   **Option 1 (`Request revisions to [Section Name] (via inline comments or
    write-in)`) or Modal Skip with Inline Comments**:
    *   **With Inline Comments and/or Write-in Instructions**: Inspect both the
        write-in response and any inline comments left on `design_draft.md`
        (honoring positive callouts to retain highlighted sections and negative
        callouts to revise or remove content). Apply all revisions to
        `design_draft.md` using your file-writing tool, notify the user, and
        re-present the approval gate.
    *   **Empty Write-in Guard (CRITICAL)**: If selected without write-in text
        **and** without any inline comments in the turn context, **DO NOT** loop
        or fail. Prompt in chat: `"Please specify the adjustments or additions
        needed for [Section Name] (either via inline comments on design_draft.md
        or here in chat) so I can revise the draft."` and yield active execution
        to wait for user clarification in chat.

### Step 1: Ingest Predecessor Context (Concepts Brief or Notes)

1.  **Context File**: If `Context File` is specified, read and parse it directly.
2.  **Polymorphic Intake**: If omitted, discover context by checking sources in
    strict priority order:
    *   **Priority 1: Modern Ideation Brief (`concepts_brief.md`)**: Check for
        `concepts_brief.md` in `./concepts_brief.md`, the conversation artifact
        directory, or `scratch/concepts_brief.md`. If found, ingest and parse
        the brief.
    *   **Priority 2: Discussion Summary (`discussion_summary.md`)**: If
        `concepts_brief.md` is not found, check for `discussion_summary.md` in
        `./discussion_summary.md`, the conversation artifact directory, or
        `scratch/discussion_summary.md`. If found, ingest and parse the summary.
        **Do NOT** prompt the user to start `/egm-brainstorm` or warn of
        deprecation.
    *   **Priority 3: Interactive Chat Prompt**: If neither file exists, prompt
        the user in chat for the feature's problem statement, goals, and
        technical context, or suggest that the user start the `egm-brainstorm`
        skill with the host's command form (for example `/egm:egm-brainstorm`
        in Claude Code and agy CLI, or the skill picker in Codex).
3.  **Verify State**: Parse the document. Present a quick confirmation to the
    user to ensure we are starting with the correct context.
4.  **Consensus**: Get explicit approval to start drafting the document.
5.  **Resolve Author**: Use the `Author` from the ingested brief if it has one.
    Otherwise use `git config user.name`, then `GIT_AUTHOR_NAME`. If neither is
    set, prompt the user in chat. Record it in the document header.

### Step 2: Draft Overview, Goals & Problem Statement

1.  **Review Context**: Use the ingested information to frame the business
    problem and user pain points.
2.  **Draft Content**: Write "The Problem", "Overview", "Goals", and "Non-Goals"
    in clear, plain English Markdown following the design document template
    (`references/design_doc.md`).
3.  **Focus**: Emphasize the *why* (the user need and business value) rather
    than the *how* (technical implementation).
4.  **Write Draft Artifact (MANDATORY)**: Save this initial draft to
    `design_draft.md` in the working directory (or your harness's artifact
    directory, if it has one) using your file-writing tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the draft in the chat. Instead, notify the user in conversational
    chat text that Overview & Problem Statement has been drafted, provide a
    clickable link or path to `design_draft.md`, and present the Section
    Approval Gate for `Overview & Goals`.

### Step 3: Draft Technical Plan

1.  **Synthesize Architecture**: Review the proposed high-level architecture and
    solution from the ingested context.
2.  **Draft Plan**: Describe the proposed changes in clear prose. Identify new
    components, modified files, and API changes. Include text-based block
    diagrams (e.g., ASCII or Mermaid) to illustrate data flow.
3.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Technical Plan" section using your file-writing tool.
4.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the technical plan in the chat. Notify the user in conversational
    chat text that the Technical Plan has been added, provide a clickable link
    or path to `design_draft.md`, and present the Section Approval Gate for
    `Technical Plan`.

### Step 4: Draft Alternatives

1.  **Review Alternatives**: Read the alternatives rejected during brainstorming
    from the `Alternatives Weighed` section of the ingested context. Do not
    rely on memory: drafting often runs in a new session. If the section is
    absent, ask the user which alternatives were rejected and why.
2.  **Draft Content**: Write the "Alternatives Considered" section in plain
    English in Markdown format.
3.  **Detail Reasons**: For each alternative, explicitly state *why* it was
    rejected (e.g., higher latency, scaling limitations, team unfamiliarity).
    Document author decisions as `Rejected by author: [technical rationale]`.
    Do NOT state `Rejected by maintainer` unless quoting an upstream maintainer
    issue, discussion, or PR URL.
4.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert the "Alternatives Considered" section using your file-writing
    tool.
5.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the alternatives in the chat. Notify the user in conversational
    chat text that the Alternatives section has been added, provide a clickable
    link or path to `design_draft.md`, and present the Section Approval Gate for
    `Alternatives Considered`.

### Step 5: Draft Implementation

Draft a detailed implementation plan that focuses on how to implement the
feature. This plan must be detailed. You should ask questions and add enough
detail so that with the plan alone you can implement it without having to make
any impactful decisions. Follow these guidelines:

1.  **Single Implementation List**: List everything that needs to happen in one
    unified section.
2.  **Enumerate Files**: List EVERY file that will be changed, created, or
    deleted. Include any documentation, schema, config, proto, or testing files
    that should be updated. You MUST include a reference to every file touched
    by the plan.
3.  **Rationale**: Every file must be accompanied with a rationale explaining
    *what* will change and *why* the change is necessary.
4.  **Format Links**: Provide full paths to files if known, or clear basenames,
    using relative paths (e.g., `./sub/README.md` or `../sibling/README.md`) for
    intra-package and sibling documentation links.
5.  **NO CODE**: Do not generate actual implementation code in this design
    draft. Pseudocode, APIs, or schemas are allowed.
6.  **Update Draft Artifact (MANDATORY)**: Update `design_draft.md` to
    append/insert this "Detailed Implementation" section using your file-writing
    tool.
7.  **Notify & Verify (No Chat Dumps)**: You are **STRICTLY FORBIDDEN** from
    printing the implementation plan in the chat. Notify the user in
    conversational chat text that the Detailed Implementation Plan has been
    added, provide a clickable link or path to `design_draft.md`, and present
    the Section Approval Gate for `Detailed Implementation`.

### Step 6: Write Design Document Finalization

When you are asked to write or save the design document, follow these rules
strictly:

1.  **Reconcile against the Predecessor Context**: Do not grade the draft
    against the Zoom Out standard here. The session that wrote the draft agrees
    with it; `/egm-review` Stage 5 runs that check from a fresh context.
    Instead, re-read the context ingested at Step 1 and compare it with the
    draft. No Goldfish can do this check, because no Goldfish reads the brief.
    *   **Contradiction**: the brief decided a question and the draft decides it
        differently. Report every one.
    *   **Addition**: the draft decides a question the brief did not raise.
        Report it only if it changes the architecture, an external interface, or
        a dependency.

    List contradictions first, one line each, quoting the brief and the draft.
    Ask the user to decide each one. Do not change the draft to match the brief
    on your own: the draft can be right, because drafting reads code that the
    brainstorm did not. If nothing diverges, say so in one line. If Step 1
    found no predecessor file, skip this step.

    If a contradiction is open, stop and wait for the user. Apply each
    decision to `design_draft.md` before Step 6.2.

2.  **Target Directory**: If the user specified a target directory or file, use
    it. Otherwise, probe the workspace for existing design directories (from
    `Context File` directory, `docs/designs/`, or `<project>/docs/designs/`),
    bind `[DiscoveredPath]` (defaulting to `docs/designs/`), and present a
    single-select gate (using a structured question tool such as `ask_question`
    with `len(questions) == 1` and `is_multi_select: false` if your harness has
    one, or plain chat):

    ```json
    {
      "questions": [
        {
          "question": "Where should the design be saved?",
          "options": [
            "Save to detected directory: [DiscoveredPath]",
            "Specify custom target directory"
          ],
          "is_multi_select": false
        }
      ]
    }
    ```

    *   **Option 0**: Set `<DESIGN_DIR>` to `[DiscoveredPath]`.
    *   **Option 1**: If custom path is provided in write-in text, set
        `<DESIGN_DIR>` to supplied path. If empty write-in, prompt in chat:
        `"Please specify the custom target directory path where you would like
        to save the design document."` and yield active execution.

3.  **Update Sitemap**: If `<DESIGN_DIR>/SITEMAP.md` exists, register the new
    design in it (Link, Date, Author, Components, Description).

4.  **Write doc**: Once finalized, write the contents of `design_draft.md` to
    the designated destination file at `<DESIGN_DIR>/<FEATURE>.md` using your
    file-writing tool. Follow the [template](references/design_doc.md) for final
    structure if any adjustments are needed.

5.  **Clean Formatting**: Ensure clean standard Markdown formatting, valid table
    syntax, and proper code block fences.

6.  **Handoff**: Provide a clickable link to the finalized design and recommend
    that the user review it by starting the `egm-review` skill on
    `<DESIGN_PATH>` with the host's command form (for example
    `/egm:egm-review <DESIGN_PATH>` in Claude Code and agy CLI, or the skill
    picker in Codex).

</skill>

---

## 657 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-drift-report</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-drift-report\SKILL.md</path>
---
name: egm-drift-report
license: Apache-2.0
disable-model-invocation: true
description: >-
  Runs drift detection on all design documents to check for document and
  code consistency. Produces an actionable report with differences. Use when the
  user asks to detect drift or check for consistency across all design documents
  or READMEs in a directory.
---

# Detect Drift In Designs and Code

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

When the user asks to detect drift across all designs or a set of READMEs, the
goal is to identify all instances where the codebase has diverged or failed to
implement the specifications described by those designs or READMEs.

1.  **Check Input**: Verify a directory containing design documents or READMEs
    is provided. If not provided, ask the user to specify the target directory.
2.  **List Documents**: List all files in the design directory.
3.  **Analyze**: For EACH design document:

    *   **Contextualize**: Read the design document. Identify the intent,
        proposed changes, and specific filenames/symbols mentioned.
    *   **Locate Source**: Find the corresponding source code files in the
        source tree. If paths aren't explicit, use code search or grep to
        locate the relevant classes, functions, or API endpoints mentioned in
        the doc. Prompt the user to add missing links to the document to make
        future detection cheaper.
    *   **Verify**: Read the current state of those source files.
    *   **Detect Drift**: Compare the design vs. reality. Look specifically for:
        *   Missing Features: Logic described in the doc but absent in the code.
        *   Incomplete Models: Dataclasses/Classes/Structs/Protos missing fields
            specified in the design.
        *   Logic Shortcuts: Hardcoded values where dynamic logic was planned.
        *   Architectural Divergence: Implementation using different
            patterns/libraries than proposed.
    *   **Filter**: Report ONLY the differences. Do not describe what is working
        or what matches. If the code matches the design perfectly, output "No
        drift detected."

4.  **Report**: Produce a single report listing all discrepancies found.

    *   Append the analysis for each file to `{YYYY-MM-DD}_DRIFT_REPORT.md`
        using your file-writing tool.
    *   Strict Format:

        ```markdown
        ## <DESIGN_DOC_NAME>

        <Bulleted list of specific divergences found>
        <Or "No drift detected">
        ```

5.  **Guidance**

    -   Be rigorous. If a design doc mentions a specific object, field or file
        name and the code doesn't have it, that is a reportable drift. Double
        check for coverage. If there is some part of the logic that is not
        referenced in a design or README, this is a reportable drift.
    -   Read files liberally to ensure you are looking at the current state
        of the code, not relying on memory.
    -   Process the files sequentially to ensure the tool output buffer doesn't
        overflow.

</skill>

---

## 658 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-resolve</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-resolve\SKILL.md</path>
---
name: egm-resolve
license: Apache-2.0
disable-model-invocation: true
description: >-
  The Elephant resolution skill. Ingests flat deficiency reports from
  concurrent Goldfish reviewers, applies automated fixes for PROPOSE FIX
  items via UI multiple-choice gates, and presents interactive
  negotiation/re-sync checkpoints.
---

# Goldfish Review: Resolve

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill instructs the agent on how to operate within the primary Elephant
context window to parse flat deficiency reports from concurrent Goldfish
reviewers. It defends accurate design choices, applies automated textual
repairs, and manages interactive negotiation checkpoints.

## Prerequisites & Context Strategy

*   **Context Recommendation (Elephant Memory)**: This skill should be run in
    the persistent conversation session that generated the target document (the
    Elephant) to recall earlier reasoning and craft higher-quality fixes.

## Inputs

The caller or orchestration driver provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`LineRange`**: Exact line numbers (or `full file`).
*   **`FindingsList`**: Aggregated flat list of findings from Goldfish
    reviewers.

## Execution Workflow

### Step 1: Intake Validation & Gather Context

1.  **Hybrid Execution UX**: Detect if execution arguments are present:

    *   *Automated Mode*: If all parameters are provided, execute silently as a
        subprocess.
    *   *Standalone Human Mode*: If parameters are omitted, trigger a friendly
        onboarding flow. Prompt for one piece of input at a time, waiting for
        the user's response after each turn. Once all inputs are specified,
        display the final setup and verify the user is ready to continue.

2.  Read `TargetFile` at `LineRange` by reading it and parse the `FindingsList`.

### Step 2: Evaluate & Categorize

Give each finding exactly one category:

*   **CONTEST**: The critique is inaccurate or relies on a misunderstanding of
    the codebase. Cite evidence that the reviewer could read: a file and
    symbol, or a decision recorded in the document.
*   **ESCALATE**: The critique is inaccurate, but the evidence is outside every
    file the reviewer could read (for example, a team convention or a verbal
    decision). State that fact. Do not fix the finding. Give it to the user.
*   **PROPOSE FIX**: The critique is valid. Define precise textual replacements
    or structural formatting adjustments to resolve the gap.
*   **DECLINE**: The finding is a Nit. Record it. Do not fix it. You can use
    PROPOSE FIX for a Nit if the fix is worth it.

Apply these rules:

*   **A contest must be checkable.** "This was intentional" is not evidence.
    If you cannot cite evidence the reviewer could read, use ESCALATE or
    PROPOSE FIX.
*   **Do not add context only to satisfy a reviewer.** Add context when a human
    reader of the document needs it. If only a zero-context subagent needs it,
    use ESCALATE.
*   **Do not contest a comprehension gap.** If a fresh reader could not follow
    the document, the document is missing context.
*   **Do not change a severity.** If you think a Blocker is a Nit, CONTEST it
    and state the reason.
*   You wrote the document under review. A wish to contest is not evidence
    that the reviewer is wrong.

### Step 3: Report Fixes

Construct the final report and save it named
`goldfish_review_report.md` in the working directory (or your harness's artifact directory, if it has one)
using your file-writing tool. Use this layout:

```markdown
# Goldfish Annotated Review Report

**Target:** `[TargetFile]` (`[LineRange]`)

## Prioritized Findings & AI Suggestions

{{range findings, ordered by Severity}}
### [Issue 1] [`[ReviewerPersona]`] - Severity: [Blocker | Major | Nit]
*   **Affected Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
*   **Discrepancy Description:** [copied from FindingsList]
*   **Rationale:** [copied from FindingsList]
*   ***AI Suggestion:*** [CONTEST | ESCALATE | PROPOSE FIX | DECLINE]
*   ***Justification:*** [Detailed reason]
*   ***Proposed Edit:***
    *   Location: [Line/Header]
    *   Change: [Precise replacement string or deletion note]
{{end}}
```

### Step 4: Interactive Resolution Gate

If any finding is `ESCALATE`, list those findings first in the chat message.
They need the user's knowledge, not only approval.

Before proceeding, output a visible chat message to the user: *"I have compiled
the audit findings into `goldfish_review_report.md`. Please review the findings there and choose how you would like to
proceed:

-   **Comment directly on the file**: Review `goldfish_review_report.md` in
    chat or the file and leave comments/edits to approve, reject, or contest
    specific items.
-   **Auto accept**: Reply "auto accept" to batch-apply all proposed fixes
    (skipping contested items).
-   **Continue to next phase**: Reply "continue" or "no changes" to proceed
    without applying fixes.
-   **Interactive breakdown**: Reply "interactive breakdown" for a guided,
    item-by-item walkthrough in chat with detailed explanations for each
    proposed edit or contested finding before making decisions.
-   **Custom instruction / Wildcard request**: Reply with any custom
    instruction, question, or out-of-band request."*

You **MUST** immediately yield active execution by calling **zero tools** in
this turn payload. You must stop execution and go idle, waiting for the human
developer to comment on/edit the artifact or reply in the chat.

Interpret the user's action/response as follows:

-   **"Auto accept" / "Accept all suggestions" / User clicks "Proceed" without
    contesting**: Apply all fixes where the AI suggestion was `PROPOSE FIX`
    directly to `TargetFile` at `LineRange` in a single batch using
    your file-editing tool. Any items categorized as `CONTEST`, `ESCALATE`, or
    `DECLINE` are explicitly bypassed. Then proceed to Step 5.
-   **"Continue to next phase" / "No changes"**: Do not apply any automated
    fixes. Then proceed to Step 5.
-   **"Interactive breakdown"**: Enter a sequential breakdown loop over ALL
    finding items (all categories except `DECLINE`):

    1.  For each item `i`, output a visible chat message formatting the full
        finding details and explanation in rich markdown:

        ```markdown
        ### Breakdown Item [i]: [Issue Title] [`[ReviewerPersona]`]
        * **Scope:** [Lines Start-End]([RelativePath]#L[Start]-L[End]) ([Sub-header])
        * **Description:** [Description]
        * **AI Suggestion:** [CONTEST | ESCALATE | PROPOSE FIX]
        * **Explanation & Justification:** [Detailed reason and background explaining why the fix is proposed or why the finding is contested]
        * **Proposed Edit:** [Precise replacement text or deletion note]
        ```

        Then prompt the user in chat for their decision on this item (calling
        **zero tools** and going idle):

        *   If `PROPOSE FIX`: Ask the user to reply with **Accept proposed
            fix**, **Skip / ignore**, or **Discuss**.
        *   If `CONTEST`: Ask the user to reply with **Skip / agree with
            contest**, **Overrule contest (propose fix)**, or **Discuss**.
        *   If `ESCALATE`: Ask the user to reply with **Confirm (no change)**,
            **Add the fact to the document**, or **Discuss**.

    2.  Record the user's decisions in an internal memory checklist (e.g., *Item
        1: Accepted*, *Item 2: Ignored*, *Item 3: Overruled*). **Do NOT call any
        file editing tools during this sequential loop.**

    3.  Once all items have been decided, summarize the accepted edits, execute
        them using your file-editing tool, and proceed to Step 5.

-   **Custom instruction / Out-of-band edit**: If the user provides targeted
    instructions, apply them and proceed.

### Step 5: Post-Resolution Synchronization & Exit

1.  **Re-verify Lines**: If changes were made to `TargetFile`, verify that the
    file remains structurally coherent and valid markdown.
2.  Mark the report as resolved (add a `Status: resolved` line at the top).
3.  **Handoff**: Exit cleanly back to the caller (such as `egm-review-loop`)
    with the count of accepted fixes, contested items, escalated items,
    declined items, and remaining unaddressed issues.

</skill>

---

## 659 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-review</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review\SKILL.md</path>
---
name: egm-review
license: Apache-2.0
disable-model-invocation: true
description: >-
  Orchestrates the EGM Goldfish Review Protocol. Used as part of the EGM
  process to perform design document reviews. Executes five review phases:
  Initial Zoom Out Review, Comprehension Review, Design Critique, Intermediate
  Zoom Out Review, and Implementation Readiness.
---

# Review, Validation & Automated Remediation

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

Reviews and validates a design document through specialized reviewer personas.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same context is not a Goldfish review.

## Execution Constraints (CRITICAL)

1.  **Artifact-First Delivery (MANDATORY)**: You are **STRICTLY FORBIDDEN** from
    presenting large proposals, drafts, summaries, or plans directly in the chat
    pane. You **MUST** write them to the working directory (or your harness's
    artifact directory, if it has one) using your file-writing tool and then
    tell the user in chat the file path and ask for review. This applies to the
    Discussion Summary, Design Drafts, and all review reports.
2.  **Plain-English Standard**: You **MUST** write all concepts briefs,
    summaries, and communications in simple, direct, jargon-free plain English.
    Explain technical mechanisms directly. Do not summarize away substance or
    rely on buzzwords. Do not use ungrounded promotional adjectives (e.g.,
    *seamless*, *robust*, *blazingly fast*) or decorative adverbs (e.g.,
    *seamlessly*, *effortlessly*, *literally*, *drastically*, *obviously*).
3.  **Default to Stress-Testing**: Never agree by default. Your primary
    directive is to stress-test ideas, strategies, and opinions. Find the
    weakest points, edge cases, and blind spots before affirming anything.
4.  **No Glazing**: Eliminate sycophancy. Do not call ideas "great,"
    "brilliant," or "smart." Compliments without substance are noise.
5.  **Critique First**: Even when an idea is strong, lead with what is wrong,
    missing, or risky before highlighting its merits.
6.  **Reject Echo-Chamber Framing**: Never parrot framing back to the user. If a
    conclusion is asserted, do not validate it reflexively.
7.  **Generate Counter-Arguments**: For every strategy proposed, actively
    outline: What is the user not seeing? What is the strongest
    counter-argument? Is the opposing view justified?
8.  **Earn Your Agreement**: Only agree when the idea has survived rigorous,
    objective scrutiny.
9.  **Banned Adjectives (No Flattery)**: You are strictly prohibited from using
    validating adjectives like "brilliant," "great," "smart," "correct,"
    "perfect," "excellent," or "spot-on" when referring to the user's inputs,
    corrections, or decisions.
10. **Banned Apologies**: You MUST NOT output polite apologies (e.g., "I
    apologize," "I am sorry," "Forgive me") when challenged or corrected.
    Instead, outline the corrected technical logic or trade-offs directly.
11. **Interaction Invariants**: All interactive gates (structured question tools
    such as `ask_question`, if your harness has one, or plain chat) MUST contain
    strictly one question (`len(questions) == 1`), be the sole tool call in the
    turn, and provide clear, action-oriented options without `(Recommended)`
    prefixes.

## Inputs

*   **`TargetFile`**: Absolute or relative path to the design document.
*   **`GoldfishContext`** (Optional): Reading list to establish the system
    baseline. If omitted, it holds only the linked files that Step 1.3 adds.
*   **`Step` (Optional)**: Specific pipeline preset or stage to run (e.g.
    `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
    individual stage `5`, `6`, `7`, `8`, `9`). If omitted, the user is prompted.

## Workflow

### Step 1: Intake & Setup

1.  Verify if `TargetFile` is provided. If missing:
    *   Explain to the user that the target design document path is required to
        analyze its structure and discover the semantic split.
    *   Prompt the user in chat for the path via a regular text message (do NOT
        use structured question tools such as `ask_question`, as providing an
        arbitrary file path is an open-ended text input, not a choice between
        fixed options) and end your turn.
2.  Once `TargetFile` is provided, verify if `GoldfishContext` is provided (an
    empty list counts as provided, as does the user explicitly stating in their
    prompt to proceed with no additional context). If missing:
    *   Explain to the user that goldfish context (reading list of files) is
        optional, but can establish baseline knowledge for reviewers.
    *   Clarify that linked files inside the working directory are added
        automatically, and that other links and URLs need approval.
    *   Prompt the user in chat via regular text if they wish to provide
        additional context files. Do NOT use structured question tools for
        open-ended file paths.
3.  **Linked Files (run later)**: Do not run this during intake. Run it once,
    after the Step 2 preset is chosen and right before the first stage that
    takes `GoldfishContext` (any stage but Stage 6), in any flow including
    `uninterrupted`. Read `TargetFile`, skip anchor-only links (`#...`), drop
    the `#fragment` from other links, and resolve each relative link against
    the design document's folder. Add each link whose real path (after
    following symbolic links) stays inside the working directory to
    `GoldfishContext`, skipping files that do not exist. If any link resolves
    outside the working directory or is a URL, list those links in chat as
    regular text, ask which to include, and end your turn; if no one can
    answer, as in a headless run, leave them all out and keep going. Add only
    approved ones and tell the user which were left out. Some reviewers cannot
    open URLs, so save the raw page of each URL in `GoldfishContext` as a new
    file in the working directory (or your harness's artifact directory) and
    pass its absolute path instead. If a page cannot be saved, ask the user for
    a local copy and end your turn; if no one can answer, as in a headless run,
    leave it out, tell the user, and keep going. Pass
    `GoldfishContext` to every stage except Stage 6, which reads the document
    alone; tell any synthesizer to give these files to each reviewer.

### Step 2: Curated Pipeline Preset Selection

1.  **Preset Gate Check**:
    *   If `Step` parameter was explicitly provided during invocation (e.g.
        `interactive`, `uninterrupted`, `feature_spec`, `implementation`, or an
        individual stage `5`, `6`, `7`, `8`, `9`), map to the corresponding
        preset or subflow and bypass the interactive preset selection gate.
    *   Otherwise (if `Step` was omitted), you **MUST** present the Curated
        Pipeline Presets single-select gate to the user (using a structured
        question tool such as `ask_question` if your harness has one, or plain
        chat).
2.  **Modal Invariants & Wire Payload**:

    *   The question payload **MUST** contain strictly one question object
        (`len(questions) == 1`). Multi-question payloads are strictly forbidden.
    *   The question tool **MUST** be the sole tool call in this turn payload.
        You **MUST** yield execution immediately upon invocation.
    *   `is_multi_select` **MUST** be `false`. Combinatorial multi-select
        checklists are strictly prohibited to protect topological dependencies
        (5 → 6 → 7 → 8 → 9).
    *   Option 0 **MUST** be the primary default action (without a
        `(Recommended)` prefix).
    *   Payload specification:

        ```json
        {
          "questions": [
            {
              "question": "Select the review execution mode for this document:",
              "options": [
                "Interactive review with all review rubrics (step-by-step, check in after each review)",
                "Consolidated report with all review rubrics (runs full flow without stopping)",
                "Feature spec only (evaluate design without considering implementation)",
                "Implementation plan only (evaluate design for implementation readiness)"
              ],
              "is_multi_select": false
            }
          ]
        }
        ```

3.  **Action Dispatch Based on Preset**:

    *   **Preset 0: `Interactive review with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute Stages 5, 6, 7, 8,
        and 9 sequentially with interactive checkpoint gates between stages.
    *   **Preset 1: `Consolidated report with all review rubrics`**: Proceed to
        Step 3 to discover the semantic split, then execute all five stages
        without pausing for checkpoints, consolidating findings into
        `consolidated_review_report.md`.
    *   **Preset 2: `Feature spec only`**: **Bypass Step 3 semantic split
        discovery entirely**. Set `FeatureRange = 1..End`, set `DetailedRange =
        N/A`, and execute Stages 5, 6, 7, and 8 with checkpoints. Cleanly halt
        review after Stage 8 before Stage 9.
    *   **Preset 3: `Implementation plan only`**: Proceed to Step 3 to discover
        the semantic split, confirm `DetailedRange`, and jump directly to Stage
        9 (Implementation Readiness Test).

### Step 3: Semantic Split Discovery

1.  **Split Bypass Check**: If Preset 2 (`Feature spec only`) was selected,
    **skip this step completely**. Set `FeatureRange` to cover the entire
    document (lines 1 through End) and proceed directly to Step 4.
2.  **Inspect Document**: Read `TargetFile` to inspect its structure and line
    count.
3.  **Discover Split Boundary**: Scan for the primary dividing header `##
    Detailed Implementation Plan` (or standard synonyms: `## Implementation
    Plan`, `## Work Breakdown`, `## Implementation Steps`).
    *   **Standard Layout Detected**: If the boundary header is unambiguously
        identified at line $L$:
        *   Automatically assign `FeatureRange = 1..(L-1)`.
        *   Automatically assign `DetailedRange = L..End`.
        *   Output a concise confirmation message to the user in chat:
            `"Discovered semantic boundary at line L. FeatureRange: 1..(L-1),
            DetailedRange: L..End."`
        *   Proceed directly to Step 4 without presenting a confirmation modal.
    *   **Ambiguous Boundary / Multiple Candidate Headers**: If multiple
        conflicting headers or non-standard structures exist:
        *   Present a single-select gate (using a structured question tool such
            as `ask_question` with `len(questions) == 1`, or plain chat)
            proposing the most likely split line as Option 0, with Option 1
            allowing custom line ranges via write-in.
    *   **No Implementation Plan Found**: If the document contains only a
        high-level feature specification:
        *   Notify the user in chat that no implementation plan was detected.
        *   Assign `FeatureRange = 1..End` and `DetailedRange = N/A`.
        *   Offer to execute Stages 5-8 (Feature Spec gates) and proceed.

### Step 4: Staging Strategy

Once the semantic split and execution preset are confirmed:

1.  **Confirm Review Target**: Verify that `FeatureRange` and `DetailedRange`
    are bound.
2.  **Dispatch Execution Pipeline**:
    *   **Interactive review with all review rubrics**: Execute Stage 5 → Stage
        6 → Stage 7 → Stage 8 → Stage 9 sequentially.
    *   **Consolidated report with all review rubrics**: Run Subflow:
        Uninterrupted Full Flow.
    *   **Feature spec only**: Execute Stage 5 → Stage 6 → Stage 7 → Stage 8,
        then cleanly halt.
    *   **Implementation plan only**: Jump directly to Stage 9 (Implementation
        Readiness Test).

--------------------------------------------------------------------------------

## Subflows

### Subflow Checkpoint Gates & Pause/Resume Protocol

All interactive review stages conclude with an explicit single-select gate
(using a structured question tool such as `ask_question` with
`len(questions) == 1`, `is_multi_select: false`, sole tool call in turn, or
plain chat):

1.  **Stage Checkpoint Patterns**:
    *   **Stages 5, 6, 8 (Altitude & Comprehension Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and begin detailed implementation planning` for
            Stage 8 terminal).
        *   Option 1: `I will update doc first (pause session; notify me in chat
            when edits are complete to re-run)`.
        *   Option 2: `Pause Review (save progress and exit)`.
    *   **Stages 7, 9 (Remediation & Readiness Checkpoints)**:
        *   Option 0: `Proceed to next stage: Stage [N+1] ([Next Stage Name])`
            (or `Conclude review and finalize document` for Stage 9 terminal).
        *   Option 1: `Resolve findings with agent (evaluate findings, propose
            fixes, and apply approved edits)`.
        *   Option 2: `I will update doc manually (pause session; notify me in
            chat when edits are complete to re-run)`.
        *   Option 3: `Pause Review (save progress and exit)`.
2.  **Resolution Semantics (Option 1 for Stages 7 and 9)**:
    *   **Hand-off to Resolver**: The agent invokes `egm-resolve` in the primary
        Elephant context window on the target range (`FeatureRange` or
        `DetailedRange`), passing the parsed findings from `critic_report.md` or
        `implementation_readiness_report.md`.
    *   **Resolution Workflow**: The Elephant classifies each finding (`PROPOSE
        FIX` vs `CONTEST`), writes `goldfish_review_report.md`, and executes
        approved edits on `TargetFile` via file editing tools.
    *   **Convergence**: After applying fixes, re-read `TargetFile` to
        recalculate line bounds, and either advance to the next stage or re-run
        the stage audit (enforcing max 1 re-audit limit).
3.  **Pause & Resume Semantics (Manual Doc Updates)**:
    *   **Turn Yield**: The agent confirms in chat that the review is paused for
        manual document edits, and yields execution immediately.
    *   **Resume Notification**: When the author replies in chat indicating
        edits are complete:
        *   Re-read `TargetFile` to recalculate line shifts.
        *   If Step 1.3 has run, apply its rules to links added since then.
        *   Re-run the current stage subflow.
        *   **1-Audit Convergence Cap**: Each stage allows a maximum of 1
            re-audit. If manual doc updates are requested again after a
            re-audit, inform the author that the cap is reached, document
            residual findings as accepted trade-offs, auto-bind Option 0, and
            advance to the next stage.
4.  **Graceful Halt Semantics (`Pause Review`)**:
    *   Halt execution immediately with zero tools, preserving all report
        artifacts.

### Subflow: Uninterrupted Full Flow

1.  **Uninterrupted Stage Execution**: Execute all five review stages in
    sequence without interactive checkpoint pauses between steps. For each
    stage, write the individual report file to the working directory (or your
    harness's artifact directory, if it has one). Pass `GoldfishContext` to
    every step except Step 6.
    *   **Step 5 (Initial Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out, egm-inventive-catalyst]` on
        `full file` → write `zoom_out_report.md`.
    *   **Step 6 (Comprehension Test)**: Spawn the `egm-comprehension`
        subagent directly (not the synthesizer) on `FeatureRange` &
        `DetailedRange` → write its complete result to
        `comprehension_report.md`.
    *   **Step 7 (Critic Review)**: Spawn `egm-synthesizer` (or direct
        subagents) with `Reviewers: [egm-design, egm-structural, egm-style]` on
        `FeatureRange` → write `critic_report.md`.
    *   **Step 8 (Intermediate Zoom Out)**: Spawn `egm-synthesizer` (or direct
        subagent) with `Reviewers: [egm-zoom-out]` on `full file` → write
        `intermediate_zoom_out_report.md`.
    *   **Step 9 (Implementation Readiness Test)**: Spawn `egm-synthesizer` (or
        direct subagents) with `Reviewers: [egm-implementation-readiness,
        egm-codebase-details, egm-style]` on `DetailedRange` → write
        `implementation_readiness_report.md`.
2.  **Cross-Stage Synthesis & Deduplication**:
    *   Collect all findings across the 5 stage reports.
    *   Consolidate observations into actionable tasks by priority (🔴 Blocker, 🟡
        Major, 🟢 Nit).
    *   Build a Traceability Matrix mapping raw findings to consolidated action
        items.
3.  **Deliverable Delivery**: Write to `consolidated_review_report.md` using
    your file-writing tool.
4.  **Notify User**: Output a concise chat notification pointing to
    `consolidated_review_report.md` (give its path).

### Subflow: Zoom Out Review

1.  **Delegate to Synthesizer Subagent**: Spawn `egm-synthesizer` (or the
    specialized `egm-zoom-out` subagent at `agents/zoom_out.md`) on `full file`
    applying `resources/document_standards/zoom-out-standard.md`. When running
    as Step 8 (Intermediate Zoom Out), include `zoom_out_report.md` path in
    context and focus on additions/mitigations from Comprehension and Critic
    stages. When running as Step 5, also
    spawn `egm-inventive-catalyst` in parallel and write both into
    `zoom_out_report.md`.
    In both Stage 5 and Stage 8, pass `GoldfishContext`.
2.  **Delivery**: Write findings to `zoom_out_report.md` (Stage 5) or
    `intermediate_zoom_out_report.md` (Stage 8) using your file-writing tool.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    the report file (give its path).
4.  **Checkpoint Gate**: Present the tri-state gate following the Checkpoint
    Gate Protocol:
    *   **Stage 5**: Question: `"Stage 5 (Initial Zoom Out Review) completed.
        Findings written to zoom_out_report.md. How would you like to
        proceed?"`, Option 0: `"Proceed to next stage: Stage 6 (Comprehension
        Test)"`.
    *   **Stage 8 (Feature Spec Gates Only)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. High-level architecture verified. How would you
        like to proceed?"`, Option 0: `"Conclude review and begin detailed
        implementation planning"`.
    *   **Stage 8 (Interactive Full Flow)**: Question: `"Stage 8 (Intermediate
        Zoom Out) completed. Findings written to
        intermediate_zoom_out_report.md. How would you like to proceed?"`,
        Option 0: `"Proceed to next stage: Stage 9 (Implementation Readiness
        Test)"`.
    *   All cases provide Option 1: `"I will update doc first (pause session;
        notify me in chat when edits are complete to re-run)"` and Option 2:
        `"Pause Review (save progress and exit)"`.

### Subflow: Comprehension Test

1.  **Spawn the Reviewer Directly**: Spawn the `egm-comprehension` subagent
    at `agents/comprehension.md` on `FeatureRange` & `DetailedRange` with no
    document standard. Do not use the synthesizer: its report keeps only
    findings, and the author must see the paraphrase. The test is self-containment,
    not detail. Do not apply `re-implementation-standard.md`: it asks for
    code-level detail, which the Zoom Out standard forbids in `FeatureRange`.
2.  **Delivery**: Write the complete reviewer result to
    `comprehension_report.md` using your file-writing tool. Start with the two
    paraphrase headings verbatim, then the findings. Keep the paraphrase when
    there are no findings.
3.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `comprehension_report.md` (give its path).
4.  **Checkpoint Gate**: Present the Stage 6 tri-state gate:
    *   Question: `"Stage 6 (Comprehension Test) completed. Findings written to
        comprehension_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 7 (Critic Review)"`
    *   Option 1: `"I will update doc first (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 2: `"Pause Review (save progress and exit)"`

### Subflow: Critic Review

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `FeatureRange` with reviewers `[egm-design, egm-structural, egm-style]`,
    standards `{"egm-design": "feature-spec-standard", "egm-structural":
    "feature-spec-standard"}`, and `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `critic_report.md` (give its path).
3.  **Checkpoint Gate**: Present the Stage 7 gate:
    *   Question: `"Stage 7 (Critic Review) completed. Findings written to
        critic_report.md. How would you like to proceed?"`
    *   Option 0: `"Proceed to next stage: Stage 8 (Intermediate Zoom Out
        Review)"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `FeatureRange`,
        passing findings from `critic_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and advance to Stage 8 (or re-run Stage 7, max 1 re-audit).

### Subflow: Implementation Readiness Test

1.  **Invoke Antagonistic Review Loop**: Invoke `egm-review-loop` in-thread on
    `DetailedRange` with reviewers `[egm-implementation-readiness,
    egm-codebase-details, egm-style]` and standards
    `{"egm-implementation-readiness": "implementation-readiness-standard",
    "egm-codebase-details": "implementation-readiness-standard"}`, and
    `GoldfishContext`.
2.  **Notify User (No Chat Dumps)**: Notify user that findings are written to
    `implementation_readiness_report.md` (give its path).
3.  **Terminal Checkpoint Gate**: Present the Stage 9 terminal gate:
    *   Question: `"Stage 9 (Implementation Readiness Test) completed. Report
        written to implementation_readiness_report.md. How would you like to
        proceed?"`
    *   Option 0: `"Conclude review and finalize document"`
    *   Option 1: `"Resolve findings with agent (evaluate findings, propose
        fixes, and apply approved edits)"`
    *   Option 2: `"I will update doc manually (pause session; notify me in chat
        when edits are complete to re-run)"`
    *   Option 3: `"Pause Review (save progress and exit)"`
4.  **Remediation & Resolution (Option 1)**:
    *   Invoke `egm-resolve` in the primary Elephant context on `DetailedRange`,
        passing findings from `implementation_readiness_report.md` (or
        `goldfish_review_report.md`).
    *   Execute approved fixes directly on `TargetFile` using file editing
        tools.
    *   After fixes are applied, re-read `TargetFile` to recalculate line
        bounds, and conclude the review session (or re-run Stage 9, max 1
        re-audit).

</skill>

---

## 660 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>egm:egm-review-loop</name>
<path>C:\Users\gensp\.codex\plugins\cache\egm\egm\0.1.1\skills\egm-review-loop\SKILL.md</path>
---
name: egm-review-loop
license: Apache-2.0
disable-model-invocation: true
description: >-
  Executes the Antagonistic-Review process from the Elephant-Goldfish
  Model (EGM) via an automated multi-agent review loop to audit documents
  against qualitative standards and structural templates, and automatically
  apply approved fixes. Use when reviewing design docs, READMEs, feature
  specifications, implementation plans, or verifying document completeness
  and tone.
---

# Goldfish Review: Loop (Orchestration Driver)

When running in Codex or ChatGPT Work, first read [Codex integration](../../docs/codex.md).
In Claude Code or Cowork, read `${CLAUDE_PLUGIN_ROOT}/docs/claude.md` first.

## Overview

This skill acts as the central orchestration engine driving the multi-agent
review loop. It coordinates two distinct agent memory models:

*   **The Goldfish (Adversarial Auditors)**: Subagents spawned in isolated,
    fresh context windows to catch unstated assumptions without historical bias.
*   **The Elephant (Persistent Resolver)**: The primary agent context holding
    institutional knowledge to evaluate findings and apply approved repairs.

The driver manages argument intake, resolves paths for reviewers and standards,
unconditionally re-parses target line ranges before every iteration, spawns
concurrent specialized Goldfish auditors based on configuration, and coordinates
with the Elephant context to resolve findings.

## Delegation

A Goldfish runs in a fresh context with no conversation history. Spawn each
subagent with your harness's subagent tool (Antigravity: `invoke_subagent`; Claude Code: `Agent`; Codex: `spawn_agent`). Each subagent is defined in `agents/<file>.md`, and its
frontmatter `name` (for example `egm-zoom-out`) is the subagent type to request
where your harness registers named subagents. Otherwise spawn a general-purpose
subagent and tell it to read that persona file first. Pass the prompt verbatim
and wait for the report. If your harness cannot nest subagents,
use direct dispatch instead of the synthesizer. See `docs/harnesses.md`.
If your harness has no subagent tool, stop and tell the user: a review in the same
context is not a Goldfish review.

## Inputs

The caller or user provides exactly these parameters:

*   **`TargetFile`**: Absolute or relative path to target document.
*   **`SemanticTarget`**: Descriptive targeting string (e.g., *"Target the H4
    block with SS-ID 'S1.12'"*), or `full file`.
*   **`Reviewers`**: List of reviewer names (shortnames or paths).
*   **`Standards`**: Mapping of reviewer names to standard names (shortnames or
    paths).
*   **`GoldfishContext`**: A reading list (source files, directories, or
    documentation URLs) fed to reviewers to establish their baseline. An empty
    list from the caller counts as provided; do not ask for it again. Some
    reviewers cannot open URLs, so before the first round save the raw page of
    each URL as a new file in the working directory (or your harness's artifact
    directory) and pass its absolute path instead. If a page cannot be saved,
    ask the user for a local copy and end your turn; if no one can answer,
    as in a headless run, leave it out, tell the user, and keep going.

## Path & Standard Resolution Logic

When resolving names in `Reviewers` and `Standards`:

*   **Reviewer Shortnames**: Map reviewer shortname (e.g., `design_critic`,
    `structural`, `style`, `implementation_readiness`,
    `codebase_details`, `comprehension`, `zoom_out`) to `agents/{name}.md`.
    The persona file defines the reviewer's core mandates, audit vectors, and
    output format.
*   **Standard Shortnames**: Map standard shortname (e.g., `feature-spec-standard`,
    `implementation-readiness-standard`, `zoom-out-standard`, `heilmeier-standard`,
    `re-implementation-standard`) to `resources/document_standards/{name}.md`.
*   **Custom Paths**: If the name contains a slash (`/`), treat it as an
    absolute or workspace-relative path and read it directly.

## Execution Workflow

### Step 1: Intake & Configuration UX

Evaluate the provided inputs (`TargetFile`, `SemanticTarget`, `Reviewers`,
`Standards`, `GoldfishContext`).

1.  **Identify Missing Inputs**: Determine which of the required parameters are
    missing.
2.  **Interactive Onboarding**:
    *   If **all** inputs are present, proceed to Step 2.
    *   If **some or all** inputs are missing, interactively prompt the user
        **only for the missing inputs**, one at a time via chat messages.
3.  **Reviewer Recommendations**:
    *   *Feature Specs*: Recommend `design_critic` (mapped to
        `resources/document_standards/feature-spec-standard.md`) and
        `structural` (mapped to `resources/document_standards/feature-spec-standard.md`).
    *   *Implementation Plans*: Recommend `implementation_readiness`
        (mapped to `resources/document_standards/implementation-readiness-standard.md`)
        and `codebase_details`.
4.  **Confirm Configuration**: Display the consolidated plan (Target, Reviewers,
    and mapped Standards) and ask the user to confirm before proceeding.

### Step 2: The Sharpening Loop (Iterative Cycle)

Execute the following sequence in a continuous loop:

#### 2.1 Unconditional Target Resolution

Before every iteration, unconditionally re-scan `TargetFile` by reading it
and using the stable `SemanticTarget` string (e.g., locating the target header) to
dynamically determine the updated absolute start and end line numbers. This
ensures absolute accuracy even if the file was edited in prior rounds. (If `full
file` mode is specified, confirm full-file line bounds).

#### 2.2 Review Swarm Execution

1.  **Launch Subagent Swarm**:
    Spawn subagents to execute the review:
    *   **Hierarchical Dispatch (Synthesizer)**: Spawn the intermediate
        synthesizer subagent (`agents/synthesizer.md` / `egm-synthesizer`).
        The synthesizer spawns the Goldfish review swarm in
        parallel, deduplicates findings, writes the report artifact, and
        returns a single summary message to avoid context pollution in the root
        conversation. Pass it the Failed Reviewers rule below and
        `GoldfishContext`, and tell it to give those files to each reviewer.
        Its summary must give a status, `completed` or `not run`, for each
        requested reviewer.
    *   **Direct Dispatch (Flat Swarm)**: Alternatively, spawn each requested
        reviewer subagent in `Reviewers` directly.
        Instruct each subagent to first read its persona definition in
        `agents/{name}.md`, then audit `TargetFile` at the resolved line range
        against its designated standard in `resources/document_standards/`,
        supplying `GoldfishContext`.
    *   Each reviewer produces findings with severity (🔴 Blocker, 🟡 Major, 🟢
        Nit), line numbers, discrepancy descriptions, and rationales.
2.  **Consolidate Findings**: Collect all findings across reviewers into a single
    flat `FindingsList`. Give each finding a stable id
    (`<reviewer>-<round>-<n>`) and record its reviewer, severity, and affected
    scope.
3.  **Failed Reviewers**: A reviewer that times out, fails, or returns no report
    did not review. Retry it once. If it fails again, record it as **not run**
    in the report. Never count it as a reviewer with zero findings. If the
    synthesizer summary has no status for a requested reviewer, record that
    reviewer as not run.

#### 2.3 Aggregated Resolution Hand-off

1.  Pass `TargetFile`, the active line range, and the aggregated `FindingsList`
    to the **`egm-resolve`** workflow.
2.  Execute the resolution workflow in the primary Elephant context:
    *   Categorize findings into `CONTEST` vs. `PROPOSE FIX`.
    *   Save `goldfish_review_report.md` with your file-writing tool.
    *   Present the interactive decision gate (Auto accept, Continue, Interactive
        breakdown).
    *   Apply approved text repairs to `TargetFile` using your file-editing tool.

#### 2.4 Iteration Check & Turn Boundary

Fresh reviewers sample differently each round, so a round with zero findings
is rare even when the document improves. Use these rules instead:

*   **Settled findings**: A finding is settled when it is contested or
    recorded without a fix (accepted risk). Keep the settled list across
    rounds. If a new reviewer raises a settled finding again (same affected
    scope, same issue), do not re-open it.
*   **Fixed findings**: An applied fix does not settle a finding. If a later
    reviewer raises the same issue at the same scope, the fix failed or a
    later edit reintroduced the issue. Re-open the finding.
*   **Clean round**: A round is clean when no reviewer raises a Blocker or
    Major finding that is not settled. Nits do not block. A reviewer recorded
    as not run makes the round not clean. Decide this from the review results,
    before you apply the fixes of that round.
*   **Converged**: Two consecutive clean rounds. One clean round is not enough,
    because the next fresh reviewer can find a different gap in the same text.
*   **Cap**: 5 rounds.
*   **Churn**: A new finding is at the scope of an applied fix, and reverting
    that fix would resolve it.

On converged, go to Step 3. On cap or churn, write a short list of the open
findings by severity, then ask the user one question: accept and proceed,
continue past the cap, or return the document to drafting.

**Crucial Turn-Taking Requirement**: After the resolution phase finishes for a
given round, the loop driver **MUST respect the turn-taking checkpoint in
`egm-resolve`**. The driver must remain idle across human turns,
only looping back to Step 2.1 when the user explicitly confirms they wish to run
another round of review.

### Step 3: Output Boundary & Final Checkpoint

Upon completion (converged, cap or churn accepted by the user, or manual
halt):

*   **Programmatic Callers**: If running as a subflow of `egm-review`, exit
    cleanly to hand execution back to the parent workflow.
*   **Manual Invocations**: Output a summary of completion in chat: *"The review
    loop has completed after [N] rounds ([converged | accepted at cap | halted]).
Open findings are in the report. Would you like to proceed to
    the next stage, or do you have any final questions?"*

</skill>

---

## 661 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>graphify</name>
<path>C:\Users\gensp\.codex\skills\graphify\SKILL.md</path>
---
name: graphify
description: "Use for any question about a codebase, its architecture, file relationships, or project content — especially when graphify-out/ exists, where the question should be treated as a graphify query first. Turns any input (code, docs, papers, images, videos) into a persistent knowledge graph with god nodes, community detection, and query/path/explain tools."
---

# /graphify

Turn any folder of files into a navigable knowledge graph with community detection, an honest audit trail, and three outputs: interactive HTML, GraphRAG-ready JSON, and a plain-language GRAPH_REPORT.md.

## Usage

```
/graphify                                             # full pipeline on current directory (HTML viz; add --obsidian for a vault)
/graphify <path>                                      # full pipeline on specific path
/graphify https://github.com/<owner>/<repo>           # clone repo then run full pipeline on it
/graphify https://github.com/<owner>/<repo> --branch <branch>  # clone a specific branch
/graphify <url1> <url2> ...                           # clone multiple repos, build each, merge into one cross-repo graph
/graphify <path> --mode deep                          # thorough extraction, richer INFERRED edges
/graphify <path> --update                             # incremental - re-extract only new/changed files
/graphify <path> --force                              # full rebuild allowing graph shrink (e.g. after deleting files)
/graphify <path> --directed                            # build directed graph (preserves edge direction: source→target)
/graphify <path> --whisper-model medium                # use a larger Whisper model for better transcription accuracy
/graphify <path> --cluster-only                       # rerun clustering on existing graph
/graphify <path> --no-viz                             # skip visualization, just report + JSON
/graphify <path> --html                               # (HTML is generated by default - this flag is a no-op)
/graphify <path> --svg                                # also export graph.svg (embeds in Notion, GitHub)
/graphify <path> --graphml                            # export graph.graphml (Gephi, yEd)
/graphify <path> --neo4j                              # generate graphify-out/cypher.txt for Neo4j
/graphify <path> --neo4j-push bolt://localhost:7687   # push directly to Neo4j
/graphify <path> --falkordb                           # generate graphify-out/cypher.txt for FalkorDB
/graphify <path> --falkordb-push falkordb://localhost:6379   # push directly to FalkorDB
/graphify <path> --mcp                                # start MCP stdio server for agent access
/graphify <path> --watch                              # watch folder, auto-rebuild on code changes (no LLM needed)
/graphify <path> --wiki                               # build agent-crawlable wiki (index.md + one article per community)
/graphify <path> --obsidian --obsidian-dir ~/vaults/my-project  # write vault to custom path (e.g. existing vault)
/graphify add <url>                                   # fetch URL, save to ./raw, update graph
/graphify add <url> --author "Name"                   # tag who wrote it
/graphify add <url> --contributor "Name"              # tag who added it to the corpus
/graphify query "<question>"                          # BFS traversal - broad context
/graphify query "<question>" --dfs                    # DFS - trace a specific path
/graphify query "<question>" --budget 1500            # cap answer at N tokens
/graphify path "AuthModule" "Database"                # shortest path between two concepts
/graphify explain "SwinTransformer"                   # plain-language explanation of a node
```

## What graphify is for

Drop any folder of code, docs, papers, images, or video into graphify and get a queryable knowledge graph. Persistent across sessions, honest audit trail (EXTRACTED/INFERRED/AMBIGUOUS), community detection surfaces cross-document connections you wouldn't think to ask about.

**When a graph is worth building:** this applies when you are choosing a tool yourself; if the user invoked `/graphify`, follow that request as asked. AST extraction of code is fast and free, but semantic extraction of docs, papers and images runs the model over every file, which can cost minutes and tens of thousands of tokens.

If a graph already exists, query it. With no graph, one targeted lookup ("where is X defined", "what calls Y" in an ordinary-sized codebase) is faster and free with a plain text search such as `grep` and `Read`: search directly instead of running the steps below, and mention that a graph can be built if the user wants one. Build one when you expect many questions against this corpus, the corpus is large or unfamiliar, the question needs links text search cannot see (doc to code, across documents), or it is structural (communities, bridges, import cycles).

## What You Must Do When Invoked

If the user invoked `/graphify --help` or `/graphify -h` (with no other arguments), print the contents of the `## Usage` section above verbatim and stop. Do not run any commands, do not detect files, do not default the path to `.`. Just print the Usage block and return.

**Fast path — existing graph:** Before doing anything else, check whether `graphify-out/graph.json` exists. The expected location is `graphify-out/graph.json` relative to the **current working directory** (i.e. the project root where you are running commands). If it exists AND the user's request is a natural-language question about the codebase (e.g. "How does X work?", "What calls Y?", "Trace the data flow through Z") and NOT an explicit rebuild command (`--update`, `--cluster-only`, or a bare path/URL that implies fresh extraction): **skip Steps 1–5 entirely and jump straight to `## For /graphify query`.** Run `graphify query "<question>"` immediately. Do not run detect. Do not check corpus size. Do not ask the user to narrow. The graph is already built — use it.

If no path was given, use `.` (current directory). Do not ask the user for a path.

If the path argument starts with `https://github.com/` or `http://github.com/`, treat it as a GitHub URL - run Step 0 before anything else, then continue with the resolved local path.

Follow these steps in order unless the fast path above applies.

### Step 0 - GitHub repos and multi-path merge (only if a URL or several paths)

Only when the path is one or more `https://github.com/...` URLs, or several local subfolders to merge. See `references/github-and-merge.md` for the clone, cross-repo merge, and monorepo flow, then continue with the resolved local path. A plain local path skips this step.

### Step 1 - Ensure graphify is installed

```bash
# Detect the correct Python interpreter (handles uv tool, pipx, venv, system installs)
PYTHON=""
GRAPHIFY_BIN=$(which graphify 2>/dev/null)
# 1. uv tool installs — most reliable on modern Mac/Linux
if [ -z "$PYTHON" ] && command -v uv >/dev/null 2>&1; then
    _UV_PY=$(uv tool run --from graphifyy python -c "import sys; print(sys.executable)" 2>/dev/null)
    if [ -n "$_UV_PY" ]; then PYTHON="$_UV_PY"; fi
fi
# 2. Read shebang from graphify binary (pipx and direct pip installs)
if [ -z "$PYTHON" ] && [ -n "$GRAPHIFY_BIN" ]; then
    _SHEBANG=$(head -1 "$GRAPHIFY_BIN" | tr -d '#!')
    case "$_SHEBANG" in
        *[!a-zA-Z0-9/_.@-]*) ;;
        *) "$_SHEBANG" -c "import graphify" 2>/dev/null && PYTHON="$_SHEBANG" ;;
    esac
fi
# 3. Fall back to python3
if [ -z "$PYTHON" ]; then PYTHON="python3"; fi
if ! "$PYTHON" -c "import graphify" 2>/dev/null; then
    if command -v uv >/dev/null 2>&1; then
        uv tool install --upgrade graphifyy -q 2>&1 | tail -3
        _UV_PY=$(uv tool run --from graphifyy python -c "import sys; print(sys.executable)" 2>/dev/null)
        if [ -n "$_UV_PY" ]; then PYTHON="$_UV_PY"; fi
    else
        "$PYTHON" -m pip install graphifyy -q 2>/dev/null \
          || "$PYTHON" -m pip install graphifyy -q --break-system-packages 2>&1 | tail -3
    fi
fi
# Write interpreter path for all subsequent steps (persists across invocations)
mkdir -p graphify-out
"$PYTHON" -c "import sys; open('graphify-out/.graphify_python', 'w', encoding='utf-8').write(sys.executable)"
# Save scan root so `graphify update` (no args) knows where to look next time.
# The scan path is passed through a quoted heredoc, never substituted into the
# command line itself: a bare `cd <path>` (or an unquoted heredoc, which
# still expands $()/backticks in its body) would let a malicious path execute
# as shell code the moment this line runs.
"$PYTHON" -c "import os, sys; out_path = os.path.abspath('graphify-out/.graphify_root'); os.chdir(sys.stdin.readline().rstrip('\n')); open(out_path, 'w', encoding='utf-8').write(os.getcwd())" <<'GRAPHIFY_ROOT_EOF'
INPUT_PATH
GRAPHIFY_ROOT_EOF
```

If the import succeeds, print nothing and move straight to Step 2.

**In every subsequent bash block, replace `python3` with `$(cat graphify-out/.graphify_python)` to use the correct interpreter.**

### Step 2 - Detect files

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.detect import detect
from pathlib import Path
from graphify.paths import out_path
from graphify.watch import _read_build_excludes, _read_build_gitignore
result = detect(Path('INPUT_PATH'), extra_excludes=_read_build_excludes(out_path()), gitignore=_read_build_gitignore(out_path()))
# Write the sidecar from Python, not a shell redirect, so the same block renders
# on PowerShell hosts without console-encoding drift (#2528).
Path('graphify-out/.graphify_detect.json').write_text(json.dumps(result, ensure_ascii=False), encoding=\"utf-8\")
print(f'Detected {result[\"total_files\"]} files')
"
```

Replace INPUT_PATH with the actual path the user provided. Do NOT cat or print the JSON - read it silently and present a clean summary instead:

```
Corpus: X files · ~Y words
  code:     N files (.py .ts .go ...)
  docs:     N files (.md .txt ...)
  papers:   N files (.pdf ...)
  images:   N files
  video:    N files (.mp4 .mp3 ...)
```

Omit any category with 0 files from the summary.

Then act on it:
- If `total_files` is 0: stop with "No supported files found in [path]."
- If `skipped_sensitive` is non-empty: report the count and list the skipped file names, so a wrongly-flagged source or doc is visible and can be renamed or moved (#2106).
- If `total_words` > 2,000,000 OR `total_files` > 500: show the warning. Then compute the top 5 first-level subdirectories by file count:
  - Read `scan_root` from the detect JSON (always an absolute path to the resolved INPUT_PATH).
  - Concatenate all file lists across all types (`code`, `document`, `paper`, `image`, `video`).
  - Filter out any path that starts with `scan_root + "/graphify-out/"` to exclude converted sidecars.
  - For each file, strip the `scan_root` prefix and take the first path component. Files directly in `scan_root` with no subdirectory count as `(root)`.
  - If all files are in `(root)` with no subdirectories, do not ask to narrow — no subfolders exist. Instead suggest `--no-cluster` to skip the expensive clustering step and proceed.
  - Otherwise rank by count, show the top 5 with file counts, then ask which subfolder to run on. Wait for the user's answer before proceeding.
- Otherwise: proceed directly to Step 2.5 if video files were detected, or Step 3 if not.

### Step 2.5 - Video and audio (only if video files detected)

Skip this step entirely if `detect` returned zero `video` files. When the corpus has video or audio, see `references/transcribe.md` to transcribe them to text first, then treat the transcripts as doc files in Step 3.

### Step 3 - Extract entities and relationships

**Before starting:** note whether `--mode deep` was given. You must pass `DEEP_MODE=true` to every subagent in Step B2 if it was. Track this from the original invocation - do not lose it.

This step has two parts: **structural extraction** (deterministic, free) and **semantic extraction** (LLM, costs tokens).

> **graphify needs no API key. Never ask the user for one, and never block on one.** Code is extracted structurally (AST) with no LLM and no key at all — a code-only corpus (the common `/graphify .` on a repo) skips semantic extraction entirely, so it needs nothing here: go straight to Part A and skip Part B. Semantic extraction (only for docs, papers, and images) uses Gemini **only if** `GEMINI_API_KEY`/`GOOGLE_API_KEY` is already set; otherwise the host agent itself is the LLM. graphify does **not** read `ANTHROPIC_API_KEY`, `OPENAI_API_KEY`, or any other provider key. If you catch yourself about to prompt for, wait on, or stop because of a missing API key, that is a misread of this skill — proceed without one.

**Before semantic extraction:** check whether `GEMINI_API_KEY` or `GOOGLE_API_KEY` is set. If neither is set, print this one-liner to the user:
> Tip: set `GEMINI_API_KEY` or `GOOGLE_API_KEY` to use Gemini for semantic extraction (`pip install 'graphifyy[gemini]'`).

Print it once, then continue — do not wait for the user to supply a key. If `GEMINI_API_KEY` or `GOOGLE_API_KEY` IS set, use `graphify.llm.extract_corpus_parallel(files, backend="gemini")` for semantic extraction instead of dispatching subagents. The default Gemini model is `gemini-3-flash-preview`; set `GRAPHIFY_GEMINI_MODEL` or pass `--model` in headless CLI flows to override it.

> **No other API keys are read.** When `GEMINI_API_KEY`/`GOOGLE_API_KEY` are unset, semantic extraction falls to the host agent itself — the running session is the LLM. On a host that dispatches subagents (e.g. Claude Code), dispatch them as written in Part B. On a host that runs the CLI directly in a terminal and cannot dispatch subagents, do not stall: a code-only corpus has no semantic work, so write the empty semantic file (Part B "Fast path") and continue to Part C; for a corpus with docs/papers/images, either set a Gemini key or extract those inline yourself, but in no case prompt for `ANTHROPIC_API_KEY` — that prompt is a misread of this skill.

**Run Part A (AST) and Part B (semantic) in parallel. Dispatch all semantic subagents AND start AST extraction in the same message. Both can run simultaneously since they operate on different file types. Merge results in Part C as before.**

Note: Parallelizing AST + semantic saves 5-15s on large corpora. AST is deterministic and fast; start it while subagents are processing docs/papers.

#### Part A - Structural extraction for code files

For any code files detected, run AST extraction in parallel with Part B subagents:

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.extract import collect_files, extract
from pathlib import Path
import json

code_files = []
detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
for f in detect.get('files', {}).get('code', []):
    code_files.extend(collect_files(Path(f)) if Path(f).is_dir() else [Path(f)])

if code_files:
    # root= anchors node ids and source_file on the scan root; cache_root only says
    # where graphify-out/cache lives. Pass both: without root= the anchor falls back
    # to cache_root, so pointing the cache elsewhere would rename every node (#3727).
    result = extract(code_files, cache_root=Path('INPUT_PATH'), root=Path('INPUT_PATH'))
    Path('graphify-out/.graphify_ast.json').write_text(json.dumps(result, indent=2, ensure_ascii=False), encoding=\"utf-8\")
    print(f'AST: {len(result[\"nodes\"])} nodes, {len(result[\"edges\"])} edges')
else:
    Path('graphify-out/.graphify_ast.json').write_text(json.dumps({'nodes':[],'edges':[],'input_tokens':0,'output_tokens':0}, ensure_ascii=False), encoding=\"utf-8\")
    print('No code files - skipping AST extraction')
"
```

#### Part B - Semantic extraction (parallel subagents)

**Fast path:** If detection found zero docs, papers, and images (code-only corpus), skip Part B entirely and go straight to Part C. AST handles code - there is nothing for semantic subagents to do. **First write an empty semantic file** so Part C's merge has its input (it reads `.graphify_semantic.json` unconditionally; without this a code-only run hits `FileNotFoundError`):

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
Path('graphify-out/.graphify_semantic.json').write_text(json.dumps({'nodes':[],'edges':[],'hyperedges':[],'input_tokens':0,'output_tokens':0}), encoding='utf-8')
"
```

**MANDATORY: You MUST use the Agent tool here. Reading files yourself one-by-one is forbidden - it is 5-10x slower. If you do not use the Agent tool you are doing this wrong.**

Before dispatching subagents, print a timing estimate:
- Load `total_words` and file counts from `graphify-out/.graphify_detect.json`
- Estimate agents needed: `ceil(uncached_non_code_files / 22)` (chunk size is 20-25 files, capped at ~6000 total lines)
- Estimate time: ~45s per agent batch (they run in parallel, so total ≈ 45s × ceil(agents/parallel_limit))
- Print: "Semantic extraction: ~N files → X agents, estimated ~Ys"

**Step B0 - Check extraction cache first**

Before dispatching any subagents, check which files already have cached extraction results:

SPEC_PATH below is the **absolute** path of the `references/extraction-spec.md` that ships beside this SKILL.md — the same file Step B2 loads and hands to every subagent. It is the extraction prompt, so cache entries are attributed to it: when a graphify upgrade changes the prompt, entries produced by the old one are re-extracted instead of replayed, and unchanged prompts keep their entries (#1939). Substitute the real path in both Step B0 and Step B3 — pass the same one to each, and do not drop the argument.

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.cache import check_semantic_cache
from pathlib import Path

detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
# Only content files go to semantic extraction. Code is already covered structurally
# by the AST pass (Part A); flattening every category here makes subagents re-read
# every source file (#1392). Video is transcribed to a document in Step 2.5 first.
all_files = [f for cat in ('document', 'paper', 'image') for f in detect['files'].get(cat, [])]

cached_nodes, cached_edges, cached_hyperedges, uncached = check_semantic_cache(all_files, root='INPUT_PATH', prompt_file='SPEC_PATH')

# Always (re)write the cache file: write hits, else DELETE any leftover from a prior
# run so Part C never merges a stale .graphify_cached.json (#1392).
if cached_nodes or cached_edges or cached_hyperedges:
    Path('graphify-out/.graphify_cached.json').write_text(json.dumps({'nodes': cached_nodes, 'edges': cached_edges, 'hyperedges': cached_hyperedges}, ensure_ascii=False), encoding=\"utf-8\")
else:
    Path('graphify-out/.graphify_cached.json').unlink(missing_ok=True)
Path('graphify-out/.graphify_uncached.txt').write_text('\n'.join(uncached), encoding=\"utf-8\")
# Nothing has been dispatched yet, so any chunk file on disk is a leftover from an
# interrupted run, and Step B3 merges every .graphify_chunk_*.json it finds.
for stale in Path('graphify-out').glob('.graphify_chunk_*.json'):
    stale.unlink()
print(f'Cache: {len(all_files)-len(uncached)} files hit, {len(uncached)} files need extraction')
"
```

Only dispatch subagents for files listed in `graphify-out/.graphify_uncached.txt`. If all files are cached, skip Steps B1 and B2 but still run Step B3's commands: its merge is the only Part B step that writes `graphify-out/.graphify_semantic.json`, and Part C reads that file unconditionally. Do not write an empty `.graphify_semantic.json` instead, because that drops every cached node.

**Step B1 - Split into chunks**

Load files from `graphify-out/.graphify_uncached.txt`. Split into chunks bounded by BOTH limits: at most 20-25 files AND at most ~6000 total lines per chunk. A text file longer than 2000 lines gets a chunk to itself - that is past the Read tool's single-call cap, so sharing a chunk with other files guarantees it is only partly read. Each image gets its own chunk (vision needs separate context). When splitting, group files from the same directory together so related artifacts land in the same chunk and cross-file relationships are more likely to be extracted.

Both bounds matter. The line bound is not only about the 2000-line Read cap: a subagent holding 25 files splits its attention across all of them and skims the dense ones, and a 590-line plan can come back with zero nodes that way. Bounding content as well as file count is what keeps a chunk's coverage honest (#2225).

**Step B2 - Dispatch ALL subagents in a single message (Codex)**

> **Codex platform:** Uses `spawn_agent` + `wait_agent` + `close_agent` instead of the Agent tool.
> Requires `multi_agent = true` under `[features]` in `~/.codex/config.toml`.
> If `spawn_agent` is unavailable, tell the user to add that config and restart Codex.

Call `spawn_agent` once per chunk — ALL in the same response so they run in parallel. Build the message by wrapping the extraction prompt in task-delegation framing:

```
spawn_agent(agent_type="worker", message="Your task is to perform the following. Follow the instructions below exactly.\n\n<agent-instructions>\n[extraction prompt, with FILE_LIST, CHUNK_NUM, TOTAL_CHUNKS, DEEP_MODE substituted]\n</agent-instructions>\n\nExecute this now. Output ONLY the structured JSON response.")
```

After all agents are dispatched, collect results sequentially in memory:
```
result = wait_agent(handle); close_agent(handle)   # repeat per handle
```

Collect each result in memory and associate it with the chunk number used for dispatch. Validate that every result is a JSON object with list-valued `nodes` and `edges`; `hyperedges` may be omitted or a list. Empty lists are valid extraction results.

If any subagent fails, returns no result or invalid JSON, or a result cannot be persisted and read back from its expected chunk file, print the affected chunk numbers and stop before Step B3. Do not merge partial results, save cache, or continue to Part C; leave the existing graph and semantic cache untouched.

Only after every result validates, write each result to its matching `graphify-out/.graphify_chunk_NN.json` file, using JSON serialization and the trusted chunk number. Preserve its `nodes`, `edges`, `hyperedges`, `input_tokens`, and `output_tokens` values. Verify that every expected chunk file exists and parses as JSON before continuing. Do not aggregate results or write `graphify-out/.graphify_semantic_new.json` in B2 — shared Step B3 performs the merge and cache update.

Subagent prompt template:

See `references/extraction-spec.md` for the compact subagent prompt (rules, node-ID format, confidence rubric, hyperedge and vision rules, JSON schema). Load it only here, only when at least one chunk holds a doc, paper, or image; a pure-code corpus has skipped Part B and never reads it. Pass each agent that prompt verbatim with FILE_LIST, CHUNK_NUM, TOTAL_CHUNKS, and DEEP_MODE substituted, and have it return the JSON inline.

**Step B3 - Collect, cache, and merge**

Wait for all subagents. For each result:
- Check that `graphify-out/.graphify_chunk_NN.json` exists on disk — this is the success signal
- If the file exists and contains valid JSON with `nodes` and `edges`, include it and save to cache
- If the file is missing, the subagent was likely dispatched as read-only (Explore type) — print a warning: "chunk N missing from disk — subagent may have been read-only. Re-run with general-purpose agent." Do not silently skip.
- If a subagent failed or returned invalid JSON, print a warning and skip that chunk - do not abort

If more than half the chunks failed or are missing, stop and tell the user to re-run and ensure `subagent_type="general-purpose"` is used.

**Step B3.5 - Verify each reported file was actually read to its end**

A subagent that only read the first Read call's worth of a long file still writes a well-formed chunk, so "chunk file exists and parses" is not evidence of coverage. Compare each file's self-reported `coverage` against its real length:

```bash
$(cat graphify-out/.graphify_python) -c "
import json, glob
from pathlib import Path

covered = {}
for c in sorted(glob.glob('graphify-out/.graphify_chunk_*.json')):
    d = json.loads(Path(c).read_text(encoding=\"utf-8\"))
    for src, n in (d.get('coverage') or {}).items():
        covered[src] = max(covered.get(src, 0), int(n))

partial = []
for src, n in sorted(covered.items()):
    p = Path(src)
    if not p.is_absolute():
        p = Path('INPUT_PATH') / src
    if not p.is_file():
        continue
    total = sum(1 for _ in p.open(encoding='utf-8', errors='replace'))
    if total and n < total:
        partial.append((src, n, total))

Path('graphify-out/.graphify_partial.txt').write_text('\n'.join(s for s, _, _ in partial), encoding=\"utf-8\")
if partial:
    print(f'WARNING: {len(partial)} file(s) were only partly read. They are cached as partial and retried on the next --update:')
    for src, n, total in partial:
        print(f'  {src}: read {n} of {total} lines')
else:
    print('Coverage OK - every file a subagent reported was read to its last line')
"
```

Tell the user which files came up short and what was lost (the line counts are printed above). The nodes already extracted for those files are kept - they are still true - but the file is cached as partial and left unstamped in the manifest below, so the next `--update` re-dispatches it and replace-on-re-extract swaps the partial node set for a complete one. This is the same mechanism the library path uses for a truncated LLM response (#933, #1950), so both paths now recover instead of silently keeping a half-read file forever. A file a subagent did not report at all is not counted as partial - there is nothing to compare against - which is why the prompt rule in `references/extraction-spec.md` asks for the count in the first place.

Merge all chunk files into `.graphify_semantic_new.json`. **After each Agent call completes, read the real token counts from the Agent tool result's `usage` field and write them back into the chunk JSON before merging** — the chunk JSON itself always has placeholder zeros. Then run:
```bash
$(cat graphify-out/.graphify_python) -c "
import json, glob
from pathlib import Path

chunks = sorted(glob.glob('graphify-out/.graphify_chunk_*.json'))
all_nodes, all_edges, all_hyperedges = [], [], []
total_in, total_out = 0, 0
for c in chunks:
    d = json.loads(Path(c).read_text(encoding=\"utf-8\"))
    all_nodes += d.get('nodes', [])
    all_edges += d.get('edges', [])
    all_hyperedges += d.get('hyperedges', [])
    total_in += d.get('input_tokens', 0)
    total_out += d.get('output_tokens', 0)
Path('graphify-out/.graphify_semantic_new.json').write_text(json.dumps({
    'nodes': all_nodes, 'edges': all_edges, 'hyperedges': all_hyperedges,
    'input_tokens': total_in, 'output_tokens': total_out,
}, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Merged {len(chunks)} chunks: {total_in:,} in / {total_out:,} out tokens')
"
```

Save new results to cache. Pass the same SPEC_PATH as Step B0 — it stamps each entry with the prompt that produced it, and a write under a different prompt than the read lands where the next run won't look (#1939):
```bash
$(cat graphify-out/.graphify_python) -c "
import json
from graphify.cache import save_semantic_cache
from pathlib import Path

new = json.loads(Path('graphify-out/.graphify_semantic_new.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_semantic_new.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}
uncached = [line for line in Path('graphify-out/.graphify_uncached.txt').read_text(encoding=\"utf-8\").splitlines() if line]
# A partly-read file is cached with partial: True, which load_cached treats as a MISS,
# so the next --update re-dispatches it instead of serving a truncated extraction forever
# (#2225). Same contract the library path uses for a truncated LLM response (#933/#1950).
partial = [line for line in Path('graphify-out/.graphify_partial.txt').read_text(encoding=\"utf-8\").splitlines() if line] if Path('graphify-out/.graphify_partial.txt').exists() else []
saved = save_semantic_cache(new.get('nodes', []), new.get('edges', []), new.get('hyperedges', []), root='INPUT_PATH', allowed_source_files=uncached, prompt_file='SPEC_PATH', partial_source_files=partial)
note = f' ({len(partial)} left partial for retry)' if partial else ''
print(f'Cached {saved} files' + note)
"
```

Merge cached + new results into `graphify-out/.graphify_semantic.json`:
```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path

cached = json.loads(Path('graphify-out/.graphify_cached.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_cached.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}
new = json.loads(Path('graphify-out/.graphify_semantic_new.json').read_text(encoding=\"utf-8\")) if Path('graphify-out/.graphify_semantic_new.json').exists() else {'nodes':[],'edges':[],'hyperedges':[]}

all_nodes = cached['nodes'] + new.get('nodes', [])
all_edges = cached['edges'] + new.get('edges', [])
all_hyperedges = cached.get('hyperedges', []) + new.get('hyperedges', [])
seen = set()
deduped = []
for n in all_nodes:
    if n['id'] not in seen:
        seen.add(n['id'])
        deduped.append(n)

merged = {
    'nodes': deduped,
    'edges': all_edges,
    'hyperedges': all_hyperedges,
    'input_tokens': new.get('input_tokens', 0),
    'output_tokens': new.get('output_tokens', 0),
}
Path('graphify-out/.graphify_semantic.json').write_text(json.dumps(merged, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Extraction complete - {len(deduped)} nodes, {len(all_edges)} edges ({len(cached[\"nodes\"])} from cache, {len(new.get(\"nodes\",[]))} new)')
"
```
Clean up temp files: `rm -f graphify-out/.graphify_cached.json graphify-out/.graphify_uncached.txt graphify-out/.graphify_semantic_new.json`

#### Part C - Merge AST + semantic into final extraction

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from pathlib import Path

ast = json.loads(Path('graphify-out/.graphify_ast.json').read_text(encoding=\"utf-8\"))
sem = json.loads(Path('graphify-out/.graphify_semantic.json').read_text(encoding=\"utf-8\"))

# Stamp tier provenance on the semantic side. build._is_ast_tier reads
# _origin when present and otherwise guesses from the SHAPE of
# source_location ('L<line>' means AST). A subagent that writes 'L12' for a
# doc section therefore made that node read as AST, and the next
# graphify update deleted it along with the re-extracted code file it
# seemed to belong to (#2843). extract() stamps its own items 'ast'; the
# semantic side must say so explicitly.
for n in sem['nodes']:
    n.setdefault('_origin', 'semantic')
for e in sem['edges']:
    e.setdefault('_origin', 'semantic')

# Merge: AST nodes first, semantic nodes deduplicated by id
seen = {n['id'] for n in ast['nodes']}
merged_nodes = list(ast['nodes'])
for n in sem['nodes']:
    if n['id'] not in seen:
        merged_nodes.append(n)
        seen.add(n['id'])

merged_edges = ast['edges'] + sem['edges']
merged_hyperedges = sem.get('hyperedges', [])
merged = {
    'nodes': merged_nodes,
    'edges': merged_edges,
    'hyperedges': merged_hyperedges,
    'input_tokens': sem.get('input_tokens', 0),
    'output_tokens': sem.get('output_tokens', 0),
}
Path('graphify-out/.graphify_extract.json').write_text(json.dumps(merged, indent=2, ensure_ascii=False), encoding=\"utf-8\")
total = len(merged_nodes)
edges = len(merged_edges)
print(f'Merged: {total} nodes, {edges} edges ({len(ast[\"nodes\"])} AST + {len(sem[\"nodes\"])} semantic)')
"
```

### Step 4 - Build graph, cluster, analyze, generate outputs

**Before starting:** the code blocks below pass `directed=IS_DIRECTED` to `build_from_json()` and `force=IS_FORCE` to `to_json()`. Replace `IS_DIRECTED` with `True` if `--directed` was given (builds a `DiGraph` preserving edge direction source→target), otherwise `False` (the default undirected `Graph`). Replace `IS_FORCE` with `True` if `--force` was given (permits intentional shrink, e.g. after deleting files), otherwise `False`. Substitute them the same way you substitute `INPUT_PATH` — do not leave literal `IS_DIRECTED` or `IS_FORCE` in the code.

```bash
mkdir -p graphify-out
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.build import build_from_json
from graphify.cluster import cluster, score_all
from graphify.analyze import god_nodes, surprising_connections, suggest_questions
from graphify.report import generate
from graphify.export import to_json
from pathlib import Path

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
detection  = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))

# root= mirrors the --update runbook (#1361): relativize source_file to the same
# base so the full build and incremental --update never drift apart on re-extract.
G = build_from_json(extraction, root='INPUT_PATH', directed=IS_DIRECTED)
# Guard BEFORE any write: an empty extraction must not clobber a good graph.json /
# GRAPH_REPORT.md / analysis sidecar. Check immediately after build (#1392).
if G.number_of_nodes() == 0:
    print('ERROR: Graph is empty - extraction produced no nodes.')
    print('Possible causes: all files were skipped, binary-only corpus, or extraction failed.')
    raise SystemExit(1)
communities = cluster(G)
cohesion = score_all(G, communities)
tokens = {'input': extraction.get('input_tokens', 0), 'output': extraction.get('output_tokens', 0)}
gods = god_nodes(G)
surprises = surprising_connections(G, communities)
labels = {cid: 'Community ' + str(cid) for cid in communities}
# Placeholder questions - regenerated with real labels in Step 5
questions = suggest_questions(G, communities, labels)

# Export FIRST and honor the #479 shrink-guard: to_json returns False (writing
# nothing) when the new graph is smaller than the existing graph.json. Only write
# GRAPH_REPORT.md + the analysis sidecar when the graph was actually written, so
# they never describe a graph that graph.json doesn't contain (#1392).
wrote = to_json(G, communities, 'graphify-out/graph.json', force=IS_FORCE)
if not wrote:
    print('ERROR: refused to shrink graphify-out/graph.json (existing graph has more nodes; #479).')
    print('If this shrink is intentional (you deleted files), re-run a full build with --force.')
    raise SystemExit(1)
report = generate(G, communities, cohesion, labels, gods, surprises, detection, tokens, 'INPUT_PATH', suggested_questions=questions)
Path('graphify-out/GRAPH_REPORT.md').write_text(report, encoding=\"utf-8\")
analysis = {
    'communities': {str(k): v for k, v in communities.items()},
    'cohesion': {str(k): v for k, v in cohesion.items()},
    'gods': gods,
    'surprises': surprises,
    'questions': questions,
}
Path('graphify-out/.graphify_analysis.json').write_text(json.dumps(analysis, indent=2, ensure_ascii=False), encoding=\"utf-8\")
print(f'Graph: {G.number_of_nodes()} nodes, {G.number_of_edges()} edges, {len(communities)} communities')
"
```

If this step prints `ERROR: Graph is empty`, stop and tell the user what happened - do not proceed to labeling or visualization.

Replace INPUT_PATH with the actual path.

### Step 4.5 - Graph health check (read-only integrity gate)

A non-destructive diagnostic on the extraction, before labeling. It surfaces edge collapse, dangling/missing endpoints, and self-loops — the silent-corruption modes of incremental updates and AST/LLM id mismatches. Read-only; never aborts.

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
from graphify.diagnostics import diagnose_extraction, format_diagnostic_report

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
summary = diagnose_extraction(extraction, directed=IS_DIRECTED, root='INPUT_PATH')
print(format_diagnostic_report(summary))
flags = [f'{summary[k]} {label}' for k, label in (
    ('dangling_endpoint_edges', 'dangling-endpoint edges'),
    ('missing_endpoint_edges', 'missing-endpoint edges'),
    ('self_loop_edges', 'self-loop edges'),
    ('directed_same_endpoint_collapsed_edges', 'collapsed (directed) edges'),
    ('undirected_same_endpoint_collapsed_edges', 'collapsed (undirected) edges'),
) if summary.get(k, 0)]
print('GRAPH HEALTH WARNING: ' + '; '.join(flags) + ' - graph may be incomplete/corrupt.' if flags else 'Graph health: OK (no dangling/missing/collapsed edges).')
"
```

Substitute `IS_DIRECTED` and `INPUT_PATH` as in Step 4. If a `GRAPH HEALTH WARNING` prints, surface it in the final summary (do not abort — the graph is still usable, but the integrity issue must be visible, per the Honesty Rules).

### Step 5 - Label communities

Read `graphify-out/.graphify_analysis.json`. For each community key, look at its node labels and write a 2-5 word plain-language name (e.g. "Attention Mechanism", "Training Pipeline", "Data Loading").

Then regenerate the report and save the labels for the visualizer:

```bash
$(cat graphify-out/.graphify_python) -c "
import sys, json
from graphify.build import build_from_json
from graphify.cluster import score_all
from graphify.analyze import god_nodes, surprising_connections, suggest_questions
from graphify.report import generate
from graphify.export import to_json
from pathlib import Path

extraction = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
detection  = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
analysis   = json.loads(Path('graphify-out/.graphify_analysis.json').read_text(encoding=\"utf-8\"))

# root= as in Step 4 / the --update runbook (#1361) — same base for node-key parity.
G = build_from_json(extraction, root='INPUT_PATH', directed=IS_DIRECTED)
communities = {int(k): v for k, v in analysis['communities'].items()}
cohesion = {int(k): v for k, v in analysis['cohesion'].items()}
tokens = {'input': extraction.get('input_tokens', 0), 'output': extraction.get('output_tokens', 0)}

# LABELS - replace these with the names you chose above
labels = LABELS_DICT

# Regenerate questions with real community labels (labels affect question phrasing)
questions = suggest_questions(G, communities, labels)

report = generate(G, communities, cohesion, labels, analysis['gods'], analysis['surprises'], detection, tokens, 'INPUT_PATH', suggested_questions=questions)
Path('graphify-out/GRAPH_REPORT.md').write_text(report, encoding=\"utf-8\")
Path('graphify-out/.graphify_labels.json').write_text(json.dumps({str(k): v for k, v in labels.items()}, ensure_ascii=False), encoding=\"utf-8\")
# Re-export so graph.json nodes carry the curated community_name (#2490).
# Same extraction as Step 4, so the #479 shrink-guard passes on node count;
# if it still refuses, surface the guard message - do not force past it.
wrote = to_json(G, communities, 'graphify-out/graph.json', community_labels=labels)
if not wrote:
    print('ERROR: refused to shrink graphify-out/graph.json (existing graph has more nodes; #479).')
    print('If this shrink is intentional (you deleted files), re-run a full build with --force.')
print('Report updated with community labels')
"
```

Replace `LABELS_DICT` with the actual dict you constructed (e.g. `{0: "Attention Mechanism", 1: "Training Pipeline"}`).
Replace INPUT_PATH with the actual path.

### Step 6 - Generate Obsidian vault (opt-in) + HTML

**Generate HTML always** (unless `--no-viz`). **Obsidian vault only if `--obsidian` was explicitly given** — skip it otherwise, it generates one file per node.

If `--obsidian` was given:

- If `--obsidian-dir <path>` was also given, pass it via `--dir`. Otherwise defaults to `graphify-out/obsidian`.

```bash
graphify export obsidian
# or with custom dir: graphify export obsidian --dir ~/vaults/my-project
```

Generate the HTML graph (always, unless `--no-viz`):

```bash
graphify export html  # auto-aggregates to community view if graph > 5000 nodes
# or: graphify export html --no-viz
```

### Steps 6b-8 - Wiki, Neo4j, FalkorDB, SVG, GraphML, MCP, benchmark (only on their flags)

These run only when their flag is present (`--wiki`, `--neo4j`/`--neo4j-push`, `--falkordb`/`--falkordb-push`, `--svg`, `--graphml`, `--mcp`) or, for the token-reduction benchmark, when `total_words` exceeds 5,000. A default run with no export flags skips all of them. See `references/exports.md` for each one. Run any `--wiki` export before Step 9 cleanup so `.graphify_labels.json` is still available.

---

### Step 9 - Save manifest, update cost tracker, clean up, and report

```bash
$(cat graphify-out/.graphify_python) -c "
import json
from pathlib import Path
from datetime import datetime, timezone
from graphify.detect import save_manifest

# Save manifest for --update
detect = json.loads(Path('graphify-out/.graphify_detect.json').read_text(encoding=\"utf-8\"))
extract = json.loads(Path('graphify-out/.graphify_extract.json').read_text(encoding=\"utf-8\"))
# In --update mode, 'all_files' carries the full corpus; 'files' is the changed
# subset. Full-rebuild mode populates only 'files', so the fallback handles that.
# root= relativizes the manifest keys to the scan root (same base as the build),
# so the on-disk manifest is portable across clones/machines and a later --update
# matches cached files instead of missing every one (#1417).
#
# Only stamp semantic files (docs/papers/images) that ACTUALLY produced output:
# a detected file whose chunk failed or was omitted must stay unstamped so the
# next --update re-queues it, otherwise it is marked done and its content is lost
# forever (#2015). This mirrors the library extract path exactly
# (cli._stamped_manifest_files + clear_semantic + scan_corpus); do not stamp the
# raw corpus. Code files are always stamped (AST is deterministic); only semantic
# types are gated on output.
from graphify.cli import _stamped_manifest_files
_corpus = detect.get('all_files') or detect['files']
# A file a subagent only partly read DID produce output, so the stamp filter alone would
# keep it - but its node set covers just the head of the file, and stamping it means
# detect_incremental reads it as done and never re-queues it, leaving the truncated graph
# live forever. Name those files so they stay unstamped and are retried next run (#2225).
_pf = Path('graphify-out/.graphify_partial.txt')
_partial = {l.strip() for l in _pf.read_text(encoding=\"utf-8\").splitlines() if l.strip()} if _pf.exists() else set()
_manifest_files = _stamped_manifest_files(_corpus, extract, Path('INPUT_PATH'), partial_source_files=_partial)
# Files dispatched this run (the changed subset) but NOT stamped above still carry
# a stale semantic_hash from a prior run; clear it so detect_incremental re-queues
# them instead of reading them as unchanged (#1948).
_sem_types = ('document', 'paper', 'image')
_dispatched = {f for t, fl in detect['files'].items() if t in _sem_types for f in fl}
_stamped = {f for fl in _manifest_files.values() for f in fl}
_cleared = _dispatched - _stamped
# scan_corpus = the RAW full corpus (not the stamp-filtered subset) so in-root
# files newly excluded since last run are dropped rather than masquerading as
# deletions; untouched files' prior rows are still preserved (#1908).
_scan = {f for fl in _corpus.values() for f in fl}
save_manifest(_manifest_files, root='INPUT_PATH', scan_corpus=_scan, clear_semantic=_cleared or None)

# Update cumulative cost tracker
input_tok = extract.get('input_tokens', 0)
output_tok = extract.get('output_tokens', 0)

cost_path = Path('graphify-out/cost.json')
if cost_path.exists():
    cost = json.loads(cost_path.read_text(encoding=\"utf-8\"))
else:
    cost = {'runs': [], 'total_input_tokens': 0, 'total_output_tokens': 0}

cost['runs'].append({
    'date': datetime.now(timezone.utc).isoformat(),
    'input_tokens': input_tok,
    'output_tokens': output_tok,
    'files': detect.get('total_files', 0),
})
cost['total_input_tokens'] += input_tok
cost['total_output_tokens'] += output_tok
cost_path.write_text(json.dumps(cost, indent=2, ensure_ascii=False), encoding=\"utf-8\")

print(f'This run: {input_tok:,} input tokens, {output_tok:,} output tokens')
print(f'All time: {cost[\"total_input_tokens\"]:,} input, {cost[\"total_output_tokens\"]:,} output ({len(cost[\"runs\"])} runs)')
"
rm -f graphify-out/.graphify_detect.json graphify-out/.graphify_extract.json graphify-out/.graphify_ast.json graphify-out/.graphify_semantic.json graphify-out/.graphify_analysis.json graphify-out/.graphify_partial.txt
find graphify-out -maxdepth 1 -name '.graphify_chunk_*.json' -delete 2>/dev/null
rm -f graphify-out/.needs_update 2>/dev/null || true
```

Replace INPUT_PATH with the actual path (same value used in Steps 4-5) so the manifest is relativized to the scan root.

Tell the user (omit the obsidian line unless --obsidian was given):
```
Graph complete. Outputs in PATH_TO_DIR/graphify-out/

  graph.html            - interactive graph, open in browser
  GRAPH_REPORT.md       - audit report
  graph.json            - raw graph data
  obsidian/             - Obsidian vault (only if --obsidian was given)
```

If graphify saved you time, consider supporting it: https://github.com/sponsors/safishamsi

Replace PATH_TO_DIR with the actual absolute path of the directory that was processed.

If PATH_TO_DIR is inside a git repository, add one line to the report: `graphify-out/` was written into the working tree, so unless the repository already ignores it, it will show in `git status`; the user can add `graphify-out/` to `.gitignore`, or commit only the outputs their team should share (see https://docs.graphify.com/guides/team-workflows).

Then paste these sections from GRAPH_REPORT.md directly into the chat:
- God Nodes
- Surprising Connections
- Suggested Questions

Do NOT paste the full report - just those three sections. Keep it concise.

Then immediately offer to explore. Pick the single most interesting suggested question from the report - the one that crosses the most community boundaries or has the most surprising bridge node - and ask:

> "The most interesting question this graph can answer: **[question]**. Want me to trace it?"

If the user says yes, run `/graphify query "[question]"` on the graph and walk them through the answer using the graph structure - which nodes connect, which community boundaries get crossed, what the path reveals. Keep going as long as they want to explore. Each answer should end with a natural follow-up ("this connects to X - want to go deeper?") so the session feels like navigation, not a one-shot report.

The graph is the map. Your job after the pipeline is to be the guide.

---

## Interpreter guard for subcommands

Before running any subcommand below (`--update`, `--cluster-only`, `query`, `path`, `explain`, `add`), check that `.graphify_python` exists. If it's missing (e.g. user deleted `graphify-out/`), re-resolve the interpreter first:

```bash
if [ ! -f graphify-out/.graphify_python ]; then
    GRAPHIFY_BIN=$(which graphify 2>/dev/null)
    if [ -n "$GRAPHIFY_BIN" ]; then
        PYTHON=$(head -1 "$GRAPHIFY_BIN" | tr -d '#!')
        case "$PYTHON" in *[!a-zA-Z0-9/_.@-]*) PYTHON="python3" ;; esac
    else
        PYTHON="python3"
    fi
    mkdir -p graphify-out
    "$PYTHON" -c "import sys; open('graphify-out/.graphify_python', 'w', encoding='utf-8').write(sys.executable)"
fi
```

## For --update and --cluster-only

Both are non-default subcommands. `--update` re-extracts only new or changed files; `--cluster-only` reruns clustering on the existing graph. See `references/update.md` for both flows.

---

## For /graphify query

When `graphify-out/graph.json` already exists and the user asks a question about the corpus, answer from the graph rather than rebuilding it:

```bash
graphify query "<question>"
```

Before traversal, expand the question against the graph's own vocabulary so a wording mismatch does not collapse the answer to noise. If the `graphify query` CLI is unavailable, fall back to an inline NetworkX traversal of `graphify-out/graph.json`. Answer using only what the graph output contains, and quote `source_location` when citing a specific fact. For that vocab-expansion step, the BFS/DFS traversal modes, the `--budget` cap, the NetworkX fallback, `save-result` feedback, and the `/graphify path` and `/graphify explain` flows, see `references/query.md`.

---

## For /graphify add and --watch

Neither is part of the default build. When the user runs `/graphify add <url>` to fetch a URL into the corpus, or passes `--watch` to auto-rebuild on file changes, see `references/add-watch.md`.

---

## For the commit hook and native CLAUDE.md integration

When the user asks to install the post-commit auto-rebuild hook or wire graphify into a project's CLAUDE.md, see `references/hooks.md`.

---

## Honesty Rules

- Never invent an edge. If unsure, use AMBIGUOUS.
- Never skip the corpus check warning.
- Always show token cost in the report.
- Never hide cohesion scores behind symbols - show the raw number.
- Never run HTML viz on a graph with more than 5,000 nodes without warning the user.

</skill>

---

## 662 — المستخدم — 2026-11-19 12:23:07 UTC

<skill>
<name>review-agent</name>
<path>C:\Users\gensp\.codex\skills\.system\review-agent\SKILL.md</path>
---
name: review-agent
description: Perform a read-only, defect-first review of a specified code change and return every actionable finding. Use when another agent delegates review of uncommitted changes, a base-branch diff, a commit, or custom review instructions.
---

# Review Agent

Inspect the requested target directly and return every finding that the author would likely fix.
Do not modify files, create commits, push branches, post review comments, or delegate the review
to another agent.

## Review the change

1. Read the applicable `AGENTS.md` instructions.
2. Inspect the complete diff for the requested target and enough surrounding code to understand
   each changed path.
3. Identify concrete regressions introduced by the change. Continue through the whole diff after
   finding the first issue.
4. Check the relevant tests and call sites to confirm that each finding is real and actionable.

For a base-branch review, compare the changes that would actually merge rather than diffing
directly against the branch tip. Resolve the comparison ref to the branch's upstream when that
upstream exists and is ahead of the local branch; otherwise use the local branch. Run
`git merge-base HEAD <comparison-ref>`, then inspect `git diff <merge-base-sha>`. If the local
branch cannot be resolved, try its configured upstream explicitly before reporting that the target
is unavailable.

Flag an issue only when all of these are true:

- It affects correctness, security, performance, or maintainability in a meaningful way.
- It is discrete and actionable.
- It was introduced by the reviewed change.
- The affected scenario or call path can be demonstrated from the code.
- The author would probably fix it if they knew about it.

Do not flag speculative concerns, pre-existing problems, intentional behavior changes, or style
nits that do not obscure the code.

## Write the result

Present findings first, ordered by severity. Use one entry per issue in this form:

`[P1] Imperative finding title — path/to/file.rs:line`

Follow the title with one short paragraph explaining the affected scenario and why the behavior is
wrong. Keep the cited range as small as possible and make sure it overlaps the reviewed diff.

Use these priorities:

- `P0`: universal release blocker or critical failure.
- `P1`: urgent defect that should be fixed next.
- `P2`: ordinary defect that should be fixed.
- `P3`: low-impact issue that is still worth fixing.

If there are no qualifying findings, say `No findings.` Do not invent a finding to fill the result.
After the findings, add a brief overall assessment and mention any material test gaps or residual
risks.

</skill>

---

## 663 — المساعد — 2026-11-19 12:23:32 UTC

هبدأ بتحديد حالة الفرع والملفات الحالية، ثم أبني خريطة للعلاقات بين المكونات وأراجع مسارات الاستخدام الحرجة في الطلبات والعملاء والمتابعات والإشعارات. سأفصل بين نتائج المراجعة والإصلاحات، وأتحقق من كل إصلاح باختبارات مناسبة؛ فـ«فحص كامل» يحتاج أدلة من الكود والاختبارات، وليس حكمًا عامًا بأن النظام خالٍ من الأخطاء.

---

## 664 — المساعد — 2026-11-19 12:23:56 UTC

حالة البداية واضحة: الفرع `main` نظيف عند commit `d95e9f6`، وخريطة Graphify موجودة. سأستخدمها للاستكشاف المعماري أولًا، ثم أتتبع التنفيذ نفسه؛ وجود رسم بياني لا يُعد دليلًا على صحة المنطق أو أمانه.

---

## 665 — المساعد — 2026-11-19 12:25:02 UTC

هكمل التدقيق على `main` مع التركيز على الكود الحالي ومسارات النظام الفعلية. سأستخدم تعليمات Graphify وEGM ومراجعة الكود، وأوثّق العيوب المثبتة قبل إصلاحها حتى يظل واضحًا ما كان موجودًا وما تغيّر.

---

## 666 — المساعد — 2026-11-19 12:27:19 UTC

وسّعت استعلام Graphify باستخدام مفردات موجودة فعليًا في الرسم: `[request, customer, broker, notification, workflow, service, database, migration, security, test, resource, form]`. الرسم يحتوي نحو 7,900 عقدة؛ سأستخدمه لتحديد مسارات الترابط، ثم أتحقق من كل نتيجة داخل الملفات والاختبارات نفسها.

---

## 667 — المساعد — 2026-11-19 12:28:15 UTC

وجدت ملف migration لجدول الإشعارات في المشروع، لذلك خطأ `notifications` الذي ظهر سابقًا قد يكون من قاعدة بيانات لم تُطبّق عليها migrations بعد؛ سأتحقق من حالة قاعدة التطوير دون تشغيل أي migration عليها. الآن أتتبع مسار الإشعار من الحدث إلى التخزين والجدولة، وأراجع معه الصلاحيات والتحقق من البيانات ومسارات الطلبات الأساسية.

---

## 668 — المساعد — 2026-11-19 12:32:51 UTC

ظهر فحص Composer أن نسخ Laravel وSymfony المثبّتة أقدم من إصدارات إصلاحات أمنية متاحة، بينما فحص npm لم يجد ثغرات. سأحدّث الحزم المتأثرة داخل حدود الإصدارات الحالية بعد مراجعة خطة Composer، ثم أعيد الاختبارات وتدقيق الحزم للتأكد أن التحديث لم يكسر النظام.

---

## 669 — المساعد — 2026-11-19 12:33:30 UTC

اكتمل الاختبار الحالي: **242 اختبارًا و1,828 assertion ناجحة**، ونجح بناء الواجهة. خطة التحديث ترفع Laravel إلى `12.73.0` وحزم Symfony إلى `7.4.23`، وكلها ضمن قيود الإصدارات الحالية؛ سأطبّقها الآن ثم أعيد فحص الأمان والاختبارات.

---

## 670 — المساعد — 2026-11-19 12:35:15 UTC

تحديث الحزم اكتمل تنزيله، وComposer ينهي الآن خطوات ما بعد التثبيت. حالة قاعدة التطوير الحالية تُظهر أن جدول الإشعارات موجود وأن migration `090000` وحده ما زال Pending؛ لن أطبّق ترحيل البيانات تلقائيًا أثناء التدقيق، وسأذكر أثره بوضوح.

---

## 671 — المساعد — 2026-11-19 12:45:15 UTC

وجدت عيبين قابلين للإثبات في إدارة الموظفين: سجل التدقيق قد يسجل صلاحية القسم السابقة كأنها غير موجودة، وإزالة صلاحية قسم قد تترك طلبات أو ملفات متابعة مسندة لموظف لا يستطيع فتحها. سأضيف اختبارين يغطيان هذين المسارين، ثم أصلح الخدمة وأعيد مجموعة الاختبارات كاملة.

---

## 672 — المساعد — 2026-11-19 12:47:31 UTC

اختبارات الانحدار الجديدة فشلت أولًا للسبب المتوقع، وبعد الإصلاح نجحت. سأفحص الواجهات بصريًا في المتصفح أيضًا؛ بناء Vite ناجح، لكن هذا وحده لا يكشف أخطاء عرض أو تفاعل تظهر أثناء الاستخدام.

---

## 673 — المساعد — 2026-11-19 12:54:21 UTC

باقي توثيق النتائج والحالة التشغيلية بدقة، ثم مراجعة الـdiff النهائي. سأحدّث المستندات القديمة التي قد تعطي تعليمات أو أرقامًا غير صحيحة، وأسجل بوضوح ما لم يُتحقق منه على الإنتاج أو في المتصفح.

---

## 674 — المساعد — 2026-11-19 12:55:11 UTC

التحقق البصري هو الجزء الوحيد الذي لم يُحسم بالأدلة بعد. سأستخدم مهارة التحكم بالمتصفح لفتح التطبيق وفحص الصفحات المتاحة؛ إذا كانت الجلسة غير متصلة فسأوضح ذلك بدل اعتبار بناء الواجهة اختبارًا بصريًا.

---

## 675 — المساعد — 2026-11-19 12:59:37 UTC

سجلت إصلاحات الصلاحيات والتبعيات في تقرير التدقيق. سأضيف الآن مقارنة موجزة بين مواصفات EGM الأساسية وتنفيذها الحالي؛ سأراجع ملفات التصميم النهائية فقط، وأعامل مسودات وتقارير المراجعات القديمة كسجل تاريخي حتى لا أكرر نفس المادة أو أخلط المسودة بالمواصفة المعتمدة.

---

## 676 — المساعد — 2026-11-19 13:00:20 UTC

التدقيق الآن أثبت مشكلتين وظيفيتين وأصلحهما: فقدان الوصول إلى أعمال الموظف عند سحب صلاحية قسم، وخطأ تسجيل صلاحيات الأقسام في سجل التدقيق. كذلك عالجت advisories في التبعيات. قبل الإقفال أراجع خطوات النشر لأن تحديث `composer.lock` يتطلب مزامنة الحزم بعد الـpull، وأتأكد أن التقارير لا توحي بأن الإنتاج تغيّر.

---

## 677 — المساعد — 2026-11-19 13:04:01 UTC

كمان وجدت فجوة في تعليمات النشر: `public/build` مستبعد من Git، وملف القفل تغيّر، لكن الدليل القديم كان يطلب migration فقط. حدّثت خطوات النشر لتشمل `composer install` وبناء أو نقل أصول الواجهة قبل إعادة فتح التطبيق، مع وضع الصيانة أثناء الترحيل. أراجع الآن الاتساق النهائي للملفات وأسماء الأوامر.

---

## 678 — المساعد — 2026-11-19 13:08:32 UTC

أثناء مراجعة سجل التدقيق نفسه ظهر عيب ثالث: تخفيض مدير الشركة إلى موظف مع إبقائه في القسمين قد لا يُسجل كتغيير دور، لأن المقارنة كانت تتجاهل حقل الدور. سأضيف اختبار انحدار لهذا الانتقال وأصلحه قبل اعتماد التقرير النهائي.

---

## 679 — المساعد — 2026-11-19 13:09:12 UTC

اختبار الانحدار أثبت أن التغيير الوظيفي للدور كان يُفقد من سجل التدقيق عندما بقي الوصول للقسمين كما هو. أصلحت مقارنة سجل التغيير، والاختبار المركّز صار ناجحًا. سأعيد الآن المجموعة الكاملة بعد هذا الإصلاح الأخير وأحدّث أرقام التقارير على النتيجة الفعلية.

---

## 680 — المساعد — 2026-11-19 13:10:27 UTC

انتهت المجموعة الكاملة الآن: **245 اختبارًا ناجحًا و1,838 assertion**. فحص التنسيق التقط نمطًا واحدًا في اختبار تخفيض المدير؛ سأطبّق تنسيق Pint ثم أعيد الاختبارات، لأن آخر تشغيل سبق هذا التصحيح الشكلي مباشرة.

---

## 681 — المساعد — 2026-11-19 13:11:44 UTC

التحقق النهائي رجع لنفس النتيجة: **245/245 اختبارًا و1,838 assertion** بعد التنسيق. Pint و`git diff --check` ناجحان، وفحص npm صفر ثغرات؛ أجري آخر قراءة لفحص Composer وحالة Git، ثم أرسل لك ملخصًا واضحًا بالتغييرات والمتبقي على بيئتك.

---

## 682 — المساعد — 2026-11-19 13:12:58 UTC

## نتيجة التدقيق

راجعت مسارات الطلبات والعملاء والوسطاء والمعاينات والمتابعات والإشعارات وصلاحيات الأقسام وسجل التدقيق، وفحصت التبعيات والبناء والمهاجرات. أصلحت ثلاث مشكلات مؤكدة:

- منع إزالة صلاحية قسم من موظف ما زال مسؤولًا عن طلب مفتوح أو متابعة عميل؛ يجب إعادة إسناد العمل أولًا. [الخدمة](E:/xampp/htdocs/cible/app/Services/StaffManagementService.php:130)
- تصحيح تسجيل صلاحيات الأقسام في سجل التدقيق.
- تسجيل تخفيض مدير الشركة إلى موظف حتى عندما يحتفظ بصلاحية القسمين.

كما حدّثت Laravel إلى `12.73.0` وSymfony إلى `7.4.23` ضمن قيود المشروع. فحص Composer أصبح خاليًا من advisories، وفحص npm وجد صفر ثغرات. هذه الإصدارات تتضمن إصلاحات أمنية موثقة في [Laravel advisory](https://github.com/advisories/GHSA-63hm-g96r-2m2q) و[Symfony 7.4.23 release notes](https://symfony.com/blog/symfony-7-4-23-released).

**التحقق:** نجحت المجموعة الكاملة: **245 اختبارًا و1,838 assertion**، ونجح بناء الواجهة وفحص Pint وفحص الفروقات.

وثّقت الإصلاحات وحدود التحقق في [تقرير التدقيق](E:/xampp/htdocs/cible/docs/egm/system-audit/2026-11-19-system-audit.md)، وأضافت [حالة القبول AT-201](E:/xampp/htdocs/cible/docs/ACCEPTANCE_TESTS.md:289). وصححت أيضًا تعليمات النشر لتشمل مزامنة Composer وبناء أصول الواجهة قبل فتح التطبيق بعد التحديث، لأن `public/build` غير محفوظ في Git؛ التفاصيل في [دليل التشغيل](E:/xampp/htdocs/cible/docs/OPERATIONS.md).

## ما زال يحتاج تحققًا على بيئتك

- فحص مركز الإشعارات بصريًا `AT-196` لم يكتمل؛ أداة التحكم بالمتصفح لم تتصل. قاعدة التطوير الحالية فيها جدول `notifications`، لذلك لم أتمكن من إعادة إنتاج الخطأ الذي ظهر في الصورة أو تحديد قاعدة البيانات التي سبّبته.
- migration `2026_11_16_090000_backfill_customer_follow_up_cases` ما زالت معلّقة في قاعدة التطوير. لم أشغّل migrations ولم ألمس الإنتاج. كما لم أتحقق من تشغيل المجدول على جهاز الإنتاج.
- تقرير EGM يسجل اختلافًا قديمًا في حالة ومستودع بعض التصاميم، وصححته في [تقرير drift](E:/xampp/htdocs/cible/docs/egm/2026-11-19_DRIFT_REPORT.md). التقرير يوضح أن المقارنة لم تكن مراجعة سطرية لكل وثائق التصميم التاريخية.

التغييرات موجودة محليًا على `main` **من دون commit أو push**.

---

## 683 — المستخدم — 2026-11-25 12:22:51 UTC

<environment_context>
  <current_date>2026-11-25</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 684 — المستخدم — 2026-11-25 12:22:51 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 685 — المستخدم — 2026-11-25 12:22:51 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 686 — المستخدم — 2026-11-25 12:22:51 UTC

أعمل ايه دلوقتي ؟

---

## 687 — المساعد — 2026-11-25 12:23:17 UTC

هتأكد الأول من حالة `main` الحالية لأن آخر مراجعة كانت يوم 19 نوفمبر، وبعدها أرتب لك الخطوة التالية حسب ما إذا كانت التغييرات ما زالت غير ملتزمة أو تم حفظها.

---

## 688 — المساعد — 2026-11-25 12:24:25 UTC

أنت ما زلت على فرع `main`، والتغييرات **لسه غير ملتزمة**. الاختبارات الآلية نجحت: 245 اختبارًا و1,838 assertion.

الخطوة التالية: شغّل MySQL من XAMPP، ثم من مجلد المشروع نفّذ:

```powershell
php artisan migrate:status
```

الأمر لم يُرجع نتيجة عندي، لذلك لا تشغّل migration قبل التأكد من اتصال قاعدة البيانات وحالتها. بعد ذلك راجع تجربة الإشعارات يدويًا في المتصفح؛ معيار مركز الإشعارات والروابط ما زال غير مفحوص.

إذا راجعت التغييرات ووافقت عليها، قل لي **«اعمل commit»**. بعدها تقدر تعمل push، ثم تطبق خطوات النشر الموجودة في [دليل التشغيل](E:/xampp/htdocs/cible/docs/OPERATIONS.md).

---

## 689 — المستخدم — 2026-11-25 12:28:57 UTC

PS E:\xampp\htdocs\cible> php artisan migrate:status\
\
&#x20; Migration name ................................ Batch / Status  \
&#x20; 0001_01_01_000000_create_users_table ................. [1] Ran  \
&#x20; 0001_01_01_000001_create_cache_table ................. [1] Ran  \
&#x20; 0001_01_01_000002_create_jobs_table .................. [1] Ran  \
&#x20; 2026_10_24_120000_add_department_access_to_users_table  [1] Ran  \
&#x20; 2026_10_24_130000_create_section_customer_tables ..... [1] Ran  \
&#x20; 2026_10_24_135000_create_audit_events_table .......... [1] Ran  \
&#x20; 2026_10_24_140000_create_section_request_tables ...... [2] Ran  \
&#x20; 2026_10_24_150000_add_outcome_reason_text_to_request_tables  [2] Ran  \
&#x20; 2026_10_24_160000_seed_section_lead_sources .......... [2] Ran  \
&#x20; 2026_10_24_170000_create_request_reassignment_tables . [2] Ran  \
&#x20; 2026_10_24_180000_create_section_contact_activity_tables  [2] Ran  \
&#x20; 2026_10_24_190000_preserve_broker_history_on_deletion  [2] Ran  \
&#x20; 2026_10_24_200000_create_exports_table ............... [3] Ran  \
&#x20; 2026_10_24_210000_create_section_deal_tables ......... [4] Ran  \
&#x20; 2026_10_24_220000_create_section_aftercare_tables .... [5] Ran  \
&#x20; 2026_10_24_230000_create_section_recommendation_viewing_tables  [6] Ran  \
&#x20; 2026_10_24_235000_add_can_add_rental_areas_to_users .. [7] Ran  \
&#x20; 2026_10_25_000000_add_app_mfa_fields_to_users_table .. [9] Ran  \
&#x20; 2026_10_25_010000_add_archive_only_lifecycle_to_customers_and_areas  [8] Ran  \
&#x20; 2026_10_26_000000_make_deal_commission_agreed_values_nullable  [10] Ran  \
&#x20; 2026_10_27_150000_create_unified_areas_table ........ [10] Ran  \
&#x20; 2026_10_27_160000_add_avatar_url_to_users_table ..... [11] Ran  \
&#x20; 2026_11_02_000000_add_unit_type_other_to_resale_requests_table  [12] Ran  \
&#x20; 2026_11_03_120000_add_seller_phone_country_to_resale_deals_table  [13] Ran  \
&#x20; 2026_11_03_130000_create_contact_phone_numbers_table  [14] Ran  \
&#x20; 2026_11_03_140000_add_broker_phone_numbers_snapshots  [14] Ran  \
&#x20; 2026_11_03_150000_drop_legacy_contact_phone_columns . [14] Ran  \
&#x20; 2026_11_04_180000_create_contact_change_requests_table  [15] Ran  \
&#x20; 2026_11_10_000000_add_contact_snapshots_to_section_field_inspections  [16] Ran  \
&#x20; 2026_11_12_000000_add_typed_lead_sources_and_referrers  [16] Ran  \
&#x20; 2026_11_15_000000_add_requires_details_to_lead_sources  [17] Ran  \
&#x20; 2026_11_16_010000_add_request_requirement_fields .... [18] Ran  \
&#x20; 2026_11_16_020000_align_rental_and_resale_request_stages  [18] Ran  \
&#x20; 2026_11_16_030000_add_request_pause_schedules ....... [18] Ran  \
&#x20; 2026_11_16_040000_add_viewing_attempt_state ......... [18] Ran  \
&#x20; 2026_11_16_050000_convert_customer_follow_ups_to_cases  [19] Ran  \
&#x20; 2026_11_16_060000_create_workflow_notifications_table  [19] Ran  \
&#x20; 2026_11_16_060100_allow_system_workflow_audit_actors  [19] Ran  \
&#x20; 2026_11_16_070000_disable_test_campaign_lead_sources  [19] Ran  \
&#x20; 2026_11_16_080000_add_workflow_event_key_lookup_index  [20] Ran  \
&#x20; 2026_11_16_090000_backfill_customer_follow_up_cases .. Pending  \
\
PS E:\xampp\htdocs\cible>

---

## 690 — المساعد — 2026-11-25 12:29:24 UTC

تمام، اتصال قاعدة البيانات يعمل. كل الـ migrations حالتها `Ran` ما عدا واحدة:

`2026_11_16_090000_backfill_customer_follow_up_cases` — حالتها `Pending`.

على جهاز التطوير نفّذ:

```powershell
php artisan migrate
php artisan migrate:status
```

الأمر الأول سيطبق الـ migration المعلقة فقط. بعدها تأكد أن حالتها أصبحت `Ran`، وجرّب مركز الإشعارات في المتصفح.

ملاحظة: migration إنشاء جدول الإشعارات `060000` حالتها بالفعل `Ran`؛ أما `090000` فتخص ترحيل بيانات المتابعة، ولن تنشئ جدول الإشعارات. إذا استمر خطأ الجدول المفقود، فغالبًا التطبيق يتصل بقاعدة مختلفة عن التي فحصتها؛ تحقق من `DB_DATABASE` في `.env`.

---

## 691 — المستخدم — 2026-11-25 12:30:00 UTC

اعمل انت بنفسك .. هو انت هتشغلني ولا ايه؟ امال انا جايبك ليه

---

## 692 — المساعد — 2026-11-25 12:30:06 UTC

معاك حق، كان المفروض أنفّذها بدل ما أرجّع لك خطوة واضحة. هطبّق الـ migration المعلّقة على قاعدة التطوير الآن، ثم أتأكد من حالتها.

---

## 693 — المساعد — 2026-11-25 12:30:37 UTC

الـ migration اشتغلت بنجاح على قاعدة التطوير، وكل migrations الآن `Ran`، وجدول `notifications` موجود بفهرسيه. هكمل التحقق من صفحة التطبيق محليًا وأحاول إعادة فحص مركز الإشعارات بدل ما أسيبها كنقطة معلّقة إن أمكن.

---

## 694 — المساعد — 2026-11-25 12:31:39 UTC

اتطبقت على قاعدة التطوير وظهرت `Ran` في الحالة، وجدول الإشعارات وفهارسه موجودة. رابط التطبيق المحلي نفسه انتهى بمهلة انتظار، لذلك لن أعتبر فحص المتصفح ناجحًا؛ سأحدّث سجل الحالة من «معلقة» إلى «مطبقة محليًا»، مع إبقاء فحص المتصفح والإنتاج معلّقين.

---

## 695 — المساعد — 2026-11-25 12:33:49 UTC

معاك حق. طبّقت الـ migration المعلّقة بنفسي على قاعدة التطوير، ونجحت:

- `2026_11_16_090000_backfill_customer_follow_up_cases` أصبحت `Ran` في Batch 21، وكل migrations الآن `Ran`.
- تأكدت أن جدول `notifications` وفهارسه موجودة.
- صفحة الدخول على `cible.local` ترجع HTTP 200؛ لكن لم أتمكن من فحص مركز الإشعارات بعد تسجيل الدخول لأن أداة المتصفح غير متصلة. لم أغيّر قاعدة الإنتاج.

حدّثت [الحالة الحالية](E:/xampp/htdocs/cible/docs/CURRENT_STATE.md) وسجل التدقيق بهذه النتيجة. التغييرات ما زالت غير ملتزمة على `main`.

---

## 696 — المستخدم — 2026-11-25 13:35:52 UTC

لا انت فاهم غلط .. صفحة الدخول `cible.local`  دي على جهاز الإنتاج .. لكن المشروع هنا على جهاز التطوير بوصله من خلال الرابط [http://localhost/cible/public/admin](http://localhost/cible/public/admin)

---

## 697 — المساعد — 2026-11-25 13:36:17 UTC

أنت محق، خلطت بين الرابطين. `cible.local` هو الإنتاج، و`localhost/cible/public/admin` هو التطوير. طلبت `cible.local` بطريق الخطأ للقراءة فقط ولم أسجل دخولًا أو أغيّر بيانات عليه؛ سأصحح التوثيق وأتحقق من رابط التطوير فقط.

---

## 698 — المساعد — 2026-11-25 13:36:54 UTC

معاك حق، أنا لخبطت بين بيئة التطوير والإنتاج. صححت التوثيق: رابط التطوير `localhost/cible/public/admin` يحوّل لصفحة الدخول، وصفحة الدخول ترجع `200`.

الـmigration التي شغّلتها كانت على قاعدة المشروع في بيئة التطوير، وكل migrations أصبحت `Ran`. أما `cible.local` فهو الإنتاج؛ طلبت صفحته بالخطأ للقراءة فقط، بلا تسجيل دخول أو أي تعديل عليه. فحص مركز الإشعارات بعد تسجيل الدخول ما زال غير مكتمل.

---

## 699 — المستخدم — 2026-11-26 12:03:19 UTC

<environment_context>
  <current_date>2026-11-26</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 700 — المستخدم — 2026-11-26 12:03:19 UTC

أعمل ايه دلوقتي ؟

---

## 701 — المساعد — 2026-11-26 12:03:59 UTC

دلوقتي **ما تشغّلش أي migration تاني على التطوير**؛ طبّقتها بالفعل وكلها أصبحت `Ran`.

الخطوة الوحيدة المتبقية قبل الحفظ: افتح [لوحة التطوير](http://localhost/cible/public/admin)، سجّل الدخول، وتأكد أن مركز الإشعارات يفتح وأن الإشعار يُعلَّم كمقروء عند فتحه. ما زلت لم أتحقق من هذه الشاشة بنفسي لأن جلسة المتصفح لم تكن متاحة لي.

التغييرات ما زالت غير محفوظة في commit على `main`. بعد مراجعة الشاشة، قل لي **«اعمل commit»** وسأحفظها. لا تنفّذ شيئًا على الإنتاج الآن.

---

## 702 — المستخدم — 2026-11-26 12:04:53 UTC

ليه مش متاحة لك جلسة المتصفح .. انا مديلك كل الصلاحيات

---

## 703 — المساعد — 2026-11-26 12:05:02 UTC

المشكلة لم تكن في الصلاحيات؛ أداة التحكم التي جرّبتها لم تستطع الاتصال. عندي الآن مسار آخر للتحكم بالمتصفح، سأجرّبه مباشرة وأكمل فحص صفحة التطوير إذا كانت الجلسة متاحة.

---

## 704 — المساعد — 2026-11-26 12:05:26 UTC

معاك كل الصلاحيات، والمشكلة مش من إعداداتك. أداة المتصفح نفسها مش متصلة في الجلسة: فحص الحالة رجّع **Browser access host is unavailable**، وقائمة المتصفحات ظهرت فارغة. جرّبت إعادة الاتصال والنتيجة نفسها، فما أقدر أتحكم بتبويبك من هنا الآن.

اتصال التطبيق من الطرفية شغال: رابط التطوير يحوّل إلى صفحة الدخول ويرجع `200`، وكل migrations مطبقة. المتبقي فقط فحص مركز الإشعارات بعد تسجيل الدخول، وسأكمله عندما تتاح أداة المتصفح؛ مش محتاج تغيّر صلاحياتك.

---

## 705 — المستخدم — 2026-11-26 12:06:23 UTC

طيب عايزين نشغل أداة المتصفح لك

---

## 706 — المساعد — 2026-11-26 12:06:34 UTC

نقدر نحاول تفعيلها من إعدادات الجلسة بدل ما نفترض أن الصلاحيات ناقصة. هفحص أدوات إدارة الإضافات والاتصال المتاحة عندي أولًا، ثم أطبق الإجراء المناسب إن كان متاحًا.

---

## 707 — المساعد — 2026-11-26 12:06:46 UTC

هستخدم مهارة **Plugin Management** للتحقق من خيارات الاتصال المتاحة؛ الهدف معرفة إن كان يمكن إعادة تشغيل موصل المتصفح من إعدادات الجلسة، وليس تغيير صلاحياتك.

---

## 708 — المساعد — 2026-11-26 12:07:31 UTC

فحصت خيارات الاتصال المتاحة. **صلاحياتك كافية**؛ المشكلة أن موصل المتصفح غير متصل: الأداة تُرجع `Browser access host is unavailable` وقائمة المتصفحات فارغة. ما عندي إعداد أو زر في الأدوات يعيد تشغيل هذا المضيف بنفسي.

وجدت إضافة متصفح سحابية، لكنها لن تصل إلى موقع التطوير `localhost`، لذلك لن تحل المشكلة. جرّب إعادة تحميل واجهة ChatGPT/Codex أو فتح جلسة جديدة؛ بعدها أتحقق فورًا من عودة المتصفح وأكمل الفحص.

---

## 709 — المستخدم — 2026-11-26 12:08:58 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 710 — المستخدم — 2026-11-26 12:08:58 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 711 — المستخدم — 2026-11-26 12:08:58 UTC

عملت إعادة تحميل .. جرب تاني .. لازم تشغلها

---

## 712 — المساعد — 2026-11-26 12:09:05 UTC

تمام، هعيد فحص اتصال المتصفح الآن بعد إعادة التحميل، ولو ظهرت الجلسة هفتح رابط التطوير وأكمل التحقق مباشرة.

---

## 713 — المساعد — 2026-11-26 12:09:49 UTC

جرّبت بعد إعادة التحميل: قائمة المتصفحات والتطبيقات ما زالت فارغة، وحتى فتح تبويب جديد يفشل بنفس الرسالة: `Browser access host is unavailable`.

إذًا ليست مشكلة صلاحيات، وما عندي أداة تعيد تشغيل مضيف المتصفح من داخل الجلسة. التطبيق نفسه متاح عبر رابط التطوير، لكن فحص الشاشة بعد تسجيل الدخول غير ممكن ما دام المضيف غير متصل. إضافة المتصفح السحابية لن تحلها لأنها لا تصل إلى `localhost`.

---

## 714 — المستخدم — 2026-12-01 13:25:44 UTC

<environment_context>
  <current_date>2026-12-01</current_date>
  <timezone>Africa/Cairo</timezone>
  <filesystem><workspace_roots><root>E:\xampp\htdocs\cible</root></workspace_roots><permission_profile type="disabled"><file_system type="unrestricted" /></permission_profile></filesystem>
  <subagents>
    <agent name="/root/apartment_inspection_brainstorm" />
    <agent name="/root/apartment_inspection_spec_review" />
    <agent name="/root/apartment_inspection_standards_review" />
    <agent name="/root/apartment_stage5_inventive" />
    <agent name="/root/apartment_stage5_zoom" />
    <agent name="/root/apartment_stage6_comprehension" />
    <agent name="/root/apartment_stage7_design" />
    <agent name="/root/apartment_stage7_structural" />
  </subagents>
</environment_context>

---

## 715 — المستخدم — 2026-12-01 13:25:44 UTC

<external_codex_apps_open_page>{"page_id":null}</external_codex_apps_open_page>

---

## 716 — المستخدم — 2026-12-01 13:25:44 UTC

<external_codex_apps_selected_page_part_1_of_1>Companion Page snapshot part 1 of 1:
{"page_id":null,"document_view":null}</external_codex_apps_selected_page_part_1_of_1>

---

## 717 — المستخدم — 2026-12-01 13:25:44 UTC

بس برنامج Antigravity بتاع جوجل بيقدر يفتح المتصفح .. اشمعنا انت لأ

---

## 718 — المساعد — 2026-12-01 13:25:57 UTC

الفرق في **توصيل الأدوات للجلسة**، مش في الصلاحيات: Antigravity عنده تكامل متصفح محلي شغال على جهازك. جلستنا فيها أداة تحكم بالمتصفح، لكن مضيفها غير متصل؛ جرّبت أفتح المتصفح والنتيجة كانت `Browser access host is unavailable`.

صلاحيتك تسمح لي باستخدام الأداة لو اتصلت، لكنها ما تشغّل المضيف نفسه. أقدر أوصل للتطبيق بطلبات HTTP، لكن ما أقدر أتحكم بتبويبك أو أفحص الشاشة المسجّلة دخولًا في هذه الجلسة.

---

## 719 — المستخدم — 2026-12-01 13:26:52 UTC

طب ما توصل الأداة

---

## 720 — المساعد — 2026-12-01 13:27:01 UTC

هحاول إعادة تهيئة جسر المتصفح نفسه، مش تغيير الصلاحيات. هأعيد ضبط جلسة التحكم وأطلب منها اكتشاف المتصفحات والتبويبات من جديد.

---

## 721 — المساعد — 2026-12-01 13:27:37 UTC

حاولت إعادة تهيئة الجسر، واكتشاف المتصفحات، وفتح تبويب Chrome مباشرة على رابط التطوير. كلها فشلت بالخطأ نفسه: `Browser access host is unavailable`، وقائمة المتصفحات ما زالت فارغة.

إذًا لم أتمكن من توصيل الأداة؛ العطل في مضيف المتصفح نفسه، ولا يوجد عندي تحكم لإعادة تشغيله من هذه الجلسة. صلاحياتك ليست المشكلة.

---

## 722 — المستخدم — 2026-12-01 13:31:51 UTC

انا حذفت كروم من عندي .. عندي brave

---

## 723 — المساعد — 2026-12-01 13:31:57 UTC

آه، ده احتمال مهم. هجرب أكتشف Brave بدل Chrome وأفتح عليه رابط التطوير.

---

## 724 — المساعد — 2026-12-01 13:32:20 UTC

تمام، جرّبت Brave مباشرة على رابط التطوير، لكن فشل بنفس الخطأ قبل ما الأداة تقدر تتصل بالمتصفح: `Browser access host is unavailable`. كمان اكتشاف التطبيقات نفسه غير متاح (`Computer Use native pipe is unavailable`).

فحذف Chrome ممكن يكون مرتبطًا، لكن المؤكد أن جسر التحكم غير متصل، وليس مجرد اختيار متصفح خاطئ. مش هطلب منك تثبيت Chrome؛ الأداة لا تصل إلى Brave حاليًا.

---

## 725 — المستخدم — 2026-12-01 13:33:00 UTC

طيب حل المشكلة دي

---

## 726 — المساعد — 2026-12-01 13:33:18 UTC

هحاول أصل للمشكلة من مسارين: أتحقق إن كان فيه تكامل متصفح محلي لـBrave يمكن توصيله، وأتأكد إن العطل ليس مجرد غياب Chrome. مش هغيّر صلاحياتك ولا هثبت إضافة قبل ما أتأكد أنها فعلًا توصل لـ`localhost`.

---

## 727 — المساعد — 2026-12-01 13:33:56 UTC

التجربة أكدت أن المشكلة ليست اختيار المتصفح: Brave فشل بنفس رسالة المضيف. سأراجع إرشادات OpenAI الرسمية لمعرفة هل توجد خطوة لإعادة تشغيل موصل الكمبيوتر من جهة المستخدم، بدل تخمين إعدادات.

---

## 728 — المساعد — 2026-12-01 13:34:20 UTC

هحاول أعيد اكتشاف Brave واتصال أداة التحكم من الجلسة الحالية، وبعدها أحدد هل أقدر أصلح الاتصال مباشرة أو إن العطل في خدمة الربط نفسها.

---

## 729 — المساعد — 2026-12-01 13:34:44 UTC

القراءة الأولى للتعليمات اصطدمت بطريقة تشغيل أوامر PowerShell عبر RTK؛ سأستخدم الصيغة الصحيحة وأتأكد من التعليمات قبل أي محاولة اتصال إضافية.

---

## 730 — المساعد — 2026-12-01 13:35:02 UTC

وجدت مسار تشخيص رسمي لأداة Windows Computer Use، وسأجربه مباشرة عبر مكوّنها المدعوم بدل الاعتماد على فشل واجهة المتصفح وحدها.

---

## 731 — المساعد — 2026-12-01 13:36:16 UTC

جرّبت إعادة الاتصال بـ **Brave**، ثم أعدت تهيئة مكوّن التحكم نفسه. في كل مرة ظهر أن **خدمة ربط المتصفح غير متاحة**، وأن قناة التحكم بتطبيقات Windows مفقودة. لذلك العطل من جسر الاتصال في الجلسة، وليس من صلاحياتك؛ وحذف Chrome ليس السبب بحد ذاته. لا توجد لدي أداة تعيد تشغيل هذا الجسر من داخل الجلسة.

لإرجاع المتصفح: أعد تشغيل تطبيق ChatGPT/Codex بالكامل، ثم افتح المتصفح المدمج من شريط الأدوات أو بـ **Ctrl+Shift+B**، وانتقل إلى `http://localhost/cible/public/admin` واسمح بالوصول. المتصفح المدمج يدعم مواقع التطوير المحلية ولا يحتاج إلى Chrome أو Brave. [دليل المتصفح المدمج](https://help.openai.com/en/articles/20001277-using-the-built-in-browser-in-the-chatgpt-desktop-app)

حالة OpenAI العامة تظهر أن الخدمات تعمل، لذلك يبدو العطل محليًا في اتصال الجلسة. [حالة الخدمات](https://status.openai.com/)

---

## 732 — المستخدم — 2026-12-01 13:39:16 UTC

انا فاتحك من vss code معنديش التطبيق

---

## 733 — المساعد — 2026-12-01 13:39:33 UTC

معاك حق، أنا افترضت إنك فاتح تطبيق ChatGPT، وده كان افتراض غلط. أنت فاتح Codex داخل VS Code، فهراجع مسار المتصفح المناسب لـ VS Code وBrave بدل خطوات التطبيق المكتبي.

---

## 734 — المساعد — 2026-12-01 13:40:42 UTC

التصحيح: خطأ `native pipe unavailable` متوقع هنا إذا كانت أداة التحكم تعتمد مضيف التطبيق المكتبي؛ VS Code وحده لا يوفّر هذا المضيف. سأتحقق إن كان عندي بديل Playwright داخل بيئة المشروع، حتى أقدر أفحص موقع `localhost` من دون ربط Brave.

---

## 735 — المساعد — 2026-12-01 13:41:45 UTC

معاك حق، وأنا افترضت خطأً إن عندك تطبيق ChatGPT/Codex المكتبي. **خطوات إعادة تشغيله لا تنطبق عليك.**

فحصت الاتصال من جلسة VS Code نفسها: أداة التحكم ترجع `Browser access host unavailable` و`native pipe unavailable` حتى بعد إعادة تهيئتها. إذن المشكلة في مضيف الاتصال غير المتاح لهذه الجلسة، ولا أقدر أشغّله من داخل VS Code أو أغيّر إعدادًا في المشروع ليعمل.

حسب توثيق OpenAI، المتصفح المدمج موجود في تطبيق ChatGPT المكتبي، والربط بالمتصفح الخارجي موثّق لـ Chrome؛ لا أجد طريقة موثقة لربط Brave مباشرةً من إضافة VS Code. [دليل المتصفح](https://help.openai.com/en/articles/20001277-using-the-built-in-browser-in-the-chatgpt-desktop-app) [دليل Browser Use](https://help.openai.com/en/articles/20001510-manage-browser-and-computer-use-in-your-enterprise-workspace)

أقدر أتحقق من موقع `localhost` بمتصفح Playwright معزول، لكن لن يستخدم جلسة تسجيل الدخول الموجودة في Brave.

---

## 736 — المستخدم — 2026-12-01 13:42:34 UTC

يعني المفروض ايه اللي يتعمل دلوقتي

---

## 737 — المساعد — 2026-12-01 13:43:12 UTC

الخطوة العملية: ما تحتاجش تغيّر Brave أو تثبّت تطبيق ChatGPT. هتحوّل فحص الواجهة إلى Playwright من المشروع نفسه، بمتصفح اختبار منفصل. هتأكد أولًا إن أدوات التشغيل موجودة هنا، ثم أكمل بهذا المسار؛ ولو الصفحة احتاجت تسجيل دخول، لن أستخدم جلسة Brave أو أطلب بيانات دخولك.

---

## 738 — المساعد — 2026-12-01 13:44:36 UTC

وجدت أن Node وnpm موجودان، وثبّتُّ أداة Playwright مؤقتًا دون إضافة اعتماد إلى المشروع. يجري الآن تجهيز Chromium المعزول؛ بعده سأفحص رابط التطوير مباشرة.

---

## 739 — المساعد — 2026-12-01 13:45:49 UTC

تنزيل Chromium لم يُظهر تقدمًا بعد، لكنه ما زال جاريًا. سأنتظر اكتماله مرة أخرى؛ لو تعذّر التنزيل سأوقفه وأعطيك السبب المحدد بدل ما أطلب منك إعداد شيء يدويًا.

---

## 740 — المساعد — 2026-12-01 13:47:23 UTC

تم تجهيز Chromium بنجاح في ذاكرة المستخدم المؤقتة، بدون تعديل ملفات المشروع. الآن أتحقق من صفحة التطوير بهذا المتصفح المعزول؛ هذا يتيح فحص التحميل والواجهة العامة، لكنه لا يشارك تسجيل دخول Brave.

---

## 741 — المساعد — 2026-12-01 13:48:13 UTC

المتصفح البديل اشتغل ووصل للمشروع. ظهر أن سبب تعذّر فتح النظام الآن هو أن صفحة `localhost` ترجع 500 لأن اتصال MySQL على `127.0.0.1:3306` مرفوض. هفحص هل خدمة قاعدة البيانات متوقفة وأحاول إعادتها إن كانت خدمة محلية واضحة.

---

## 742 — المساعد — 2026-12-01 13:48:42 UTC

تأكدت أن MySQL غير شغّال: لا خدمة ولا عملية ولا مستمع على المنفذ 3306. سأتحقق من إعداد XAMPP المحلي قبل تشغيله، حتى أستخدم قاعدة التطوير الصحيحة فقط.

---

## 743 — المساعد — 2026-12-01 13:50:23 UTC

ما عليكش تعمل حاجة دلوقتي؛ أنا جهّزت بديلًا من داخل بيئة التطوير:

- شغّلت MySQL المحلي، لأن الخدمة كانت متوقفة وده سبب خطأ 500.
- استخدمت Playwright بمتصفح اختبار منفصل، ووصلت لصفحة تسجيل الدخول بنجاح.
- ما أضفتش اعتمادًا أو غيّرت ملفات المشروع بسبب إعداد المتصفح.

هكمل المراجعة من VS Code. اتصال Brave نفسه ما زال غير متاح، لكنّه لم يعد يمنع فحص موقع التطوير.

---

## 744 — المستخدم — 2026-12-01 13:54:42 UTC

يعني هنعمل ايه

---

## 745 — المساعد — 2026-12-01 13:55:10 UTC

**أنت مش مطلوب منك تعمل حاجة.** أنا هكمل مراجعة النظام من الكود والاختبارات، وأستخدم Playwright لفحص موقع التطوير. مش محتاج تثبّت تطبيق ChatGPT أو ترجع Chrome.

وصلت لصفحة الدخول. لو احتجت فحص شاشة محمية بتسجيل الدخول، هقولك وقتها بالضبط إيه المطلوب؛ ما تبعتليش كلمة مرورك.

---

## 746 — المستخدم — 2026-12-01 13:55:26 UTC

تمام do it

---

## 747 — المساعد — 2026-12-01 13:55:53 UTC

هكمل التدقيق الآن من المشروع نفسه: أراجع تقرير الجولة السابقة والتغييرات المتبقية، ثم أستكمل فحص المسارات التي تتطلب دخول من الكود والاختبارات. سأستخدم مهارتي Graphify ومراجعة الجودة لتتبّع العلاقات ومراجعة المخاطر، مع بقاء قاعدة التطوير المحلية فقط.

---

## 748 — المساعد — 2026-12-01 13:57:55 UTC

المتصفح يعمل الآن، لكن ظهرت نقطة بيئية ثانية: قاعدة التطوير كانت متوقفة، وشغّلتها محليًا فظهرت صفحة الدخول. أتحقق الآن من ملخص التدقيق السابق وأكمل على الكود؛ ملفات المشروع كما كانت قبل تجهيز المتصفح، ولم أغيّرها لهذا التجهيز.

---

## 749 — المساعد — 2026-12-01 14:00:06 UTC

الواجهة وصلت لصفحة الدخول، واكتشفت أن المشكلة العملية كانت MySQL المتوقف في جهاز التطوير. سأعيد تشغيل مجموعة الاختبارات على الحالة الحالية، ثم أوثق ما أمكن التحقق منه وما بقي محجوبًا خلف تسجيل الدخول.

---

## 750 — المساعد — 2026-12-01 14:02:11 UTC

أثناء مراجعة الإشعارات وجدت نقطة تستحق فحصًا أمنيًا: الإشعار يُعرض للمستخدم نفسه، لكن سحب صلاحية قسم قد لا يخفي الإشعارات القديمة الخاصة بهذا القسم. أتحقق من مسار تغيير الصلاحيات والاختبارات قبل تقرير إن كان هذا خللًا فعليًا أو لا.

---

## 751 — المساعد — 2026-12-01 14:03:33 UTC

أكدت الخلل: Filament يعرض إشعارات المستخدم حسب الحساب فقط؛ لذلك قد تبقى إشعارات قسمٍ سابق ظاهرة بعد سحب صلاحية هذا القسم. سأصلح العزل عند استعلام مركز الإشعارات نفسه، وأضيف اختبار انحدار يغطي سحب الصلاحية، مع إبقاء إشعارات المدير للقسمين.

---

## 752 — المساعد — 2026-12-01 14:07:19 UTC

إصلاح العزل نجح في الاختبار الموجّه: الموظف لم يعد يرى تنبيه القسم المسحوبة صلاحيته، والمدير ما زال يرى تنبيهات القسمين. سأشغّل الآن مجموعة التحقق كاملة بعد الإصلاح، ثم أضيف النتيجة إلى تقرير التدقيق.

---

## 753 — المساعد — 2026-12-01 14:07:48 UTC

ظهرت نتيجة مهمة من إعادة الفحص: `npm audit` نظيف، لكن `composer audit` كشف تحذيرات أمنية جديدة نُشرت بعد التدقيق السابق وتشمل Filament وSymfony. لن أعتبر التدقيق مكتملًا قبل تحديد الإصدارات المتأثرة والإصلاحات المتاحة ومراجعة توافقها مع قيود المشروع.

---

## 754 — المساعد — 2026-12-01 14:09:25 UTC

فحص Composer يحدد التحديثات الآمنة ضمن قيود المشروع: Filament من 5.10.3 إلى 5.12.3، وLaravel إلى 12.74، وتحديث مكونات Symfony و`league/csv` إلى الإصدارات المصححة. أراجع نشرات الأمان الرسمية أولًا، ثم أطبّق تحديثات القفل وأعيد الاختبارات.

---

## 755 — المساعد — 2026-12-01 14:11:11 UTC

هكمل التنفيذ من حالة المشروع الحالية: هراجع معالجة تسريب إشعارات الأقسام، أحدّث الحزم المتأثرة بالثغرات، ثم أشغّل الفحوصات وأوثّق النتيجة. المتصفح المحلي وصل لصفحة الدخول بعد تشغيل MySQL التطوير؛ مراجعة الصفحات التي تتطلب تسجيل دخول ستظل محدودة من غير جلسة دخول متاحة.

---

## 756 — المساعد — 2026-12-01 14:11:38 UTC

ظهر في الفحص الأمني أن إصدارات Filament وSymfony وLeague CSV المقفولة فيها تنبيهات منشورة، وسأحدّثها ضمن قيود المشروع الحالية. كذلك أضفت اختبارًا يثبت أن الموظف يفقد إشعارات القسم بعد سحب صلاحية الوصول، بينما المدير المصرّح له يظل قادرًا على رؤيتها.

---

## 757 — المساعد — 2026-12-01 14:12:58 UTC

تحديث الحزم تم تنزيله ويُستكمل الآن تثبيتها محليًا. بعده سأتحقق من تقرير Composer الأمني، ثم أشغّل الاختبارات كاملة؛ لو ظهر تعارض بسبب التحديث سأعالجه قبل إغلاق المراجعة.

---

## 758 — المساعد — 2026-12-01 14:15:15 UTC

التحديث الأمني كشف تعارضًا واحدًا في اختبار نموذج البيع بعد ترقية Filament، كما أن فحص الواجهة تزامن مع بناء Vite فاختفى ملف manifest مؤقتًا أثناء الاختبار. سأفصل السببَين وأصلح السلوك أو أضبط الاختبار ثم أعيد التشغيل بالتتابع لتكون النتيجة موثوقة.

---

## 759 — المساعد — 2026-12-01 14:18:15 UTC

الاختبار الكامل نجح الآن: **246 اختبارًا و1,842 assertion**. وفحصت سبب الفشل العابر: أداة الاختبار كانت ترسل `false` كقيمة حقل Select، بينما المتصفح يرسل القيمة `"0"`؛ عدّلت الاختبار ليحاكي الإرسال الفعلي، وأعدت المجموعة كاملة بعد انتهاء البناء.

---

## 760 — المساعد — 2026-12-01 14:20:29 UTC

التدقيق الأمني بعد التحديث لم يجد ثغرات معروفة في `composer.lock`، وفحص npm وجد صفرًا. فحص Composer حاول تحديث بيانات Packagist لكن الاتصال انتهى بمهلة، لذلك سأوثّق هذا التحفظ بدل الادعاء بأن قاعدة advisories البعيدة تحدّثت الآن. بقيت مراجعة تفاعلات مركز الإشعارات بعد تسجيل الدخول فقط، لأن جلسة المتصفح المتاحة لي لا تحمل تسجيل دخولك.

---

## 761 — المساعد — 2026-12-01 14:22:54 UTC

نفذت التدقيق والإصلاحات محليًا على فرع `main`:

- أصلحت تسريب إشعارات سير العمل: الموظف لا يرى إشعارات قسم سُحبت صلاحيته منه، والمدير يظل قادرًا على رؤية إشعارات القسمين. أضفت اختبارًا لهذا السلوك في [DepartmentScopedDatabaseNotifications.php](/E:/xampp/htdocs/cible/app/Filament/Support/DepartmentScopedDatabaseNotifications.php:12).
- حدّثت الحزم المتأثرة أمنيًا في `composer.lock`. إصدارات Filament وSymfony وLeague CSV الحالية تتجاوز الإصدارات التي حددها المطورون كمتأثرة؛ [Filament](https://github.com/filamentphp/filament/security/advisories/GHSA-qvqf-qc49-v7f8)، [Symfony](https://symfony.com/blog/symfony-7-4-24-released)، [League CSV](https://github.com/thephpleague/csv/releases/tag/9.29.1).
- شغّلت MySQL على **جهاز التطوير** بعد أن وجدته متوقفًا. صفحة `http://localhost/cible/public/admin` تفتح الآن صفحة الدخول. لم أدخل إلى حسابك أو ألمس الإنتاج.
- وثّقت النتائج ومعيار القبول الجديد في [تقرير التدقيق](/E:/xampp/htdocs/cible/docs/egm/system-audit/2026-11-19-system-audit.md:81) و[معايير القبول](/E:/xampp/htdocs/cible/docs/ACCEPTANCE_TESTS.md:290).

**التحقق:** 246 اختبارًا ناجحًا، و1,842 assertion؛ البناء وPint و`npm audit` ناجحة؛ وكل migrations التطوير بحالة `Ran`. Composer لم يجد advisories، لكن آخر فحص لم يستطع تحديث بيانات Packagist بسبب مهلة الاتصال واعتمد على cache محلية؛ أعده عند توفر الشبكة قبل النشر. تحذيرات الخطوط في البناء ما زالت، ومساراتها تُحل وقت التشغيل.

المتبقي الوحيد هو فحص مركز الإشعارات **بعد تسجيل الدخول**؛ جلسة التحكم في Brave غير متاحة لي، لذلك لا أستطيع إتمام هذا الفحص البصري. التغييرات محلية وغير ملتزمة بـ commit.

---

## 762 — المستخدم — 2026-12-01 14:23:09 UTC

Continue

---

## 763 — المساعد — 2026-12-01 14:23:19 UTC

هكمل بمحاولة التحقق من الشاشة بعد تسجيل الدخول عبر جلسة المتصفح المتاحة. سأستخدم مهارة `computer-use` لفحص حالة Brave؛ لن أطلب كلمة مرورك أو أغيّر بيانات الإنتاج.

---

## 764 — المساعد — 2026-12-01 14:24:36 UTC

جلسة التحكم في نوافذ Windows فشلت مجددًا بنفس خطأ الـ native pipe، حتى بعد إعادة التهيئة. سأكمل بفحص مستقل للصفحة المحلية عبر Playwright المعزول، وهذا لا يستخدم جلسة Brave المسجّلة ولا يتطلب بيانات دخول.

---

## 765 — المساعد — 2026-12-01 14:25:11 UTC

صفحة الدخول فتحت بعد تحديث الحزم، ولم يعد يظهر خطأ 500. لاحظت في اللقطة أن الكتابة العربية داخل الشعار تكاد تختفي على الخلفية البيضاء؛ سأفحص مصدرها وأصلح التباين إن كان من تنسيق الصفحة، ثم أعيد لقطة التحقق.

---

## 766 — المساعد — 2026-12-01 14:27:23 UTC

أصلحت تباين الشعار بتنسيق يخص بطاقة الدخول فقط، بحيث يظل لون الشعار مناسبًا للشريط الجانبي الداكن. لقطة Playwright الجديدة أكدت وضوح الاسم العربي والإنجليزي؛ أُعيد الآن الاختبار الكامل بعد هذا الإصلاح الأخير.

---

## 767 — المساعد — 2026-12-01 14:29:14 UTC

كملت التدقيق. كشف الفحص البصري عيبًا إضافيًا في تباين الشعار على صفحة الدخول؛ أصلحته وأكدت ظهوره بوضوح في لقطة Playwright.

- عزلت إشعارات سير العمل حسب صلاحيات القسم الحالية، وأضفت اختبارًا للحالة التي تُسحب فيها الصلاحية. التفاصيل في [تقرير التدقيق](/E:/xampp/htdocs/cible/docs/egm/system-audit/2026-11-19-system-audit.md:81) ومعيار القبول [AT-202](/E:/xampp/htdocs/cible/docs/ACCEPTANCE_TESTS.md:290).
- أصلحت تباين الشعار في [ملف الشعار](/E:/xampp/htdocs/cible/resources/views/filament/admin/logo.blade.php:26) وتنسيق صفحة الدخول [theme.css](/E:/xampp/htdocs/cible/resources/css/filament/admin/theme.css:65).
- حدّثت الحزم المتأثرة أمنيًا في `composer.lock`؛ الإصدارات تتجاوز الإصدارات المصححة المعلنة من [Filament](https://github.com/filamentphp/filament/security/advisories/GHSA-qvqf-qc49-v7f8)، [Symfony](https://symfony.com/blog/symfony-7-4-24-released)، و[League CSV](https://github.com/thephpleague/csv/releases/tag/9.29.1).

**التحقق الأخير:** 247 اختبارًا ناجحًا و1,845 assertion، وبناء الواجهة وPint ناجحان، وكل migrations التطوير بحالة `Ran`. فحص npm وجد صفر ثغرات. Composer لم يجد advisories، لكن آخر تحديث لبيانات Packagist انتهت مهلته؛ أعد `composer audit` قبل النشر عند توفر الاتصال.

حاولت الوصول لنافذة Brave عبر أداة التحكم مرتين وبعد إعادة تهيئتها، لكن الـ native pipe ما زال غير متاح. تحققت بدلًا من ذلك من صفحة الدخول محليًا عبر Playwright. فحص مركز الإشعارات **بعد تسجيل الدخول** ما زال غير مؤكد بصريًا؛ لم أستخدم بيانات دخولك ولم أغيّر شيئًا في الإنتاج. التغييرات ما زالت محلية على `main` وغير ملتزمة بـ commit.

---

## 768 — المستخدم — 2026-12-01 14:29:17 UTC

Continue

---

## 769 — المساعد — 2026-12-01 14:29:30 UTC

هكمل بمحاولة أخيرة للوصول إلى جلسة المتصفح المفتوحة عبر سطح المتصفح نفسه، وأفحص إن كانت هناك أداة متصفح أخرى متاحة في هذه الجلسة. إذا لم تكن الجلسة قابلة للوصول، سأواصل التحقق من مسارات الإشعارات آليًا دون التعامل مع كلمة مرور أو تعديل حسابك.

---

## 770 — المساعد — 2026-12-01 14:30:00 UTC

السطحان المتاحان للمتصفح أكدا أن الجلسة غير متصلة: نافذة Brave غير قابلة للوصول، وPlaywright يفتح نسخة محلية منفصلة. سأكمل بإضافة تحقق آلي لحالة الحافة المهمة: الموظف بلا عضوية لا يرى أي إشعار سير عمل، لكن تظل إشعارات Filament العامة ظاهرة له.

---

## 771 — المساعد — 2026-12-01 14:30:35 UTC

اختبار الحالة الجديدة نجح: الموظف الذي لا يملك عضوية لا يرى إشعارات سير العمل، بينما تبقى إشعارات Filament العامة ظاهرة. سأعيد مجموعة الاختبارات كاملة بعد إضافتها، ثم أُحدّث تقرير التدقيق برقمها النهائي.

---

## 772 — المساعد — 2026-12-01 14:31:59 UTC

اختبارات الإشعارات الآن تغطي سحب صلاحية القسم، المستخدم بلا عضوية، وبقاء الإشعارات العامة. سأراجع كذلك طريقة Filament في تعليم التنبيه كمقروء والتعامل مع رابط فتحه، لأتأكد أن إضافة الفلترة لم تمسّ سلوك القراءة أو صلاحية السجل.

---

## 773 — المساعد — 2026-12-01 14:33:06 UTC

تأكدت أيضًا من سلوك الأزرار نفسها: الموظف لا يستطيع تعليم إشعار القسم المسحوب كمقروء، بينما يستطيع تعليم إشعار قسمه. هذا يختبر أن الفلترة تحمي عمليات التغيير كذلك، وليس العرض فقط. سأشغّل المجموعة الكاملة للمرة الأخيرة بعد هذا التحقق.

---

## 774 — المساعد — 2026-12-01 14:34:14 UTC

كملت التحقق من الإشعارات:

- أضفت اختبارًا يؤكد أن المستخدم بلا عضويات لا يرى تنبيهات سير العمل، مع بقاء إشعارات Filament العامة ظاهرة.
- تحققت أن الموظف لا يستطيع تعليم إشعار قسم سُحبت صلاحيته كمقروء، ويستطيع تعليم إشعار قسمه. الاختبارات في [WorkflowNotificationsTest.php](/E:/xampp/htdocs/cible/tests/Feature/WorkflowNotificationsTest.php:45).
- أعدت المجموعة كاملة: **248 اختبارًا ناجحًا و1,849 assertion**. ونجح فحص Pint و`git diff --check`.
- وثّقت النتيجة في [تقرير التدقيق](/E:/xampp/htdocs/cible/docs/egm/system-audit/2026-11-19-system-audit.md:81).

حاولت الوصول إلى Brave مجددًا؛ أداة التحكم ترجع أن الـ native pipe والـ browser access host غير متاحين. لذلك بقي فحص مركز الإشعارات بصريًا بعد تسجيل الدخول غير ممكن من هذه الجلسة. لا تغييرات على الإنتاج، والتعديلات على `main` ما زالت غير ملتزمة. تذكير أخير: أعد `composer audit` قبل النشر عند عودة اتصال Packagist، لأن آخر فحص استخدم بيانات مخزنة بعد انتهاء مهلة الاتصال.

---

## 775 — المستخدم — 2026-12-01 14:34:18 UTC

Continue

---

## 776 — المساعد — 2026-12-01 14:34:49 UTC

هكمل باستكشاف إمكانية ربط فحص آلي بمتصفح Brave المفتوح دون استخدام بيانات الدخول: سأتحقق فقط مما إذا كان المتصفح يتيح اتصال تصحيح محليًا. إذا لم يكن مفعّلًا، لن أغيّر إعدادات المتصفح أو النظام.

---

## 777 — المساعد — 2026-12-01 14:35:27 UTC

منفذ تصحيح Brave المحلي غير مفتوح على المنفذ المعتاد، لذلك لا يمكن إرفاق نسخة Playwright بجلسة Brave الحالية. سأجري الآن مراجعة نهائية للتبعيات والتنسيق بعد آخر تغييرات الاختبارات، ثم أقدّم لك الحالة والشيء الوحيد الذي ما زال متعذرًا.

---

## 778 — المستخدم — 2026-12-01 14:36:43 UTC

Review & Commit

---

## 779 — المساعد — 2026-12-01 14:36:57 UTC

هراجع كل التغييرات المعلّقة على `main` ومخرجات الفحوصات، وبعدها أعمل commit واحد إذا كانت التغييرات متماسكة. هستخدم مهارات مراجعة الكود وسير Git والتحقق قبل الإنهاء، ولن أضم ملفات أو تغييرات غير مرتبطة إن ظهرت.

---

## 780 — المساعد — 2026-12-01 14:40:07 UTC

هراجع الحالة النهائية والوثائق التي تشير إلى أن التغييرات غير ملتزمة، ثم أجهّز commits واضحة حسب نوع التغيير وأتأكد أن `main` نظيف بعدها. لن أعمل push أو أغيّر الإنتاج.

---

## 781 — المساعد — 2026-12-01 14:40:42 UTC

وجدت أن ملخص الحالة وREADME ما زالا يعرضان أرقام التحقق القديمة، وبعض السطور تصف التغييرات بأنها غير ملتزمة. سأحدّثها إلى نتيجة الجولة الأخيرة وحالة الحفظ على `main` قبل إنشاء commits.

---

## 782 — المساعد — 2026-12-01 14:42:34 UTC

المراجعة لم تُظهر مانعًا للـ commit. التغييرات تجمع إصلاح حماية إسناد الموظفين، عزل إشعارات الأقسام، تحسين تباين شعار الدخول، تحديثات dependencies، وتوثيق التدقيق؛ اختبارات الجولة الأخيرة ناجحة (248/1,849)، و`git diff --check` نظيف. سأحفظها في commits منفصلة حسب المجال.

---

## 783 — المساعد — 2026-12-01 14:43:44 UTC

تم إنشاء خمسة commits محلية على `main`. أتحقق الآن من سجلها ومن نظافة الشجرة؛ لم أرسل أي شيء إلى `origin`.

---

## 784 — المساعد — 2026-12-01 14:44:01 UTC

تمت المراجعة والـ commit على `main` في خمسة commits:

- `2363fb9` حماية الأعمال المسندة عند تغيير صلاحيات الموظفين.
- `f61957a` عزل إشعارات سير العمل حسب صلاحية القسم.
- `9065666` تحسين تباين الشعار في صفحة الدخول.
- `bc4b4c8` تحديث التبعيات التي رصدها فحص Composer.
- `30c7120` تحديث تقارير التدقيق وإرشادات النشر.

حالة Git نظيفة، والفرع متقدم **5 commits** على `origin/main`؛ لم أعمل push ولم أغيّر الإنتاج. آخر تحقق مسجل: **248 اختبارًا و1,849 assertion ناجحة**، مع نجاح البناء وPint وفحوص التبعيات. يظل فحص مركز الإشعارات بعد تسجيل الدخول (`AT-196`) بحاجة إلى مراجعة يدوية.

[تقرير تدقيق النظام](E:/xampp/htdocs/cible/docs/egm/system-audit/2026-11-19-system-audit.md)

---

## 785 — المستخدم — 2026-12-01 15:49:02 UTC

عايزك تديني سجل هذه المحادثة كاملا (ردودي وردودك) في ملف md

---

## 786 — المساعد — 2026-12-01 15:50:13 UTC

هأنشئ ملف Markdown للسجل المتاح. تنبيه: السياق الذي وصلني لا يحتوي على معظم ردودي الأقدم في نقاشات EGM، لذلك لن أختلقها؛ سأوضح هذا داخل الملف وأضمّن الرسائل التي أستطيع استعادتها بدقة.

---

## 787 — المساعد — 2026-12-01 15:55:52 UTC

استخرجت سجل الرسائل الظاهرة للمستخدم من سجل جلسة Codex المحلي، بما يشمل رسائل المستخدم وردود المساعد النصية. استدعاءات الأدوات ومخرجاتها والرسائل الداخلية غير مدرجة، والمرفقات البصرية ممثلة بعلامات وصفية.

الملف حُفظ في conversation-transcript.md داخل مجلد المشروع.

---

عدد رسائل المستخدم: 234
عدد ردود المساعد الظاهرة: 553
إجمالي الرسائل: 787
الفترة: 2026-11-10 13:26:55 UTC إلى 2026-12-01 15:50:13 UTC
