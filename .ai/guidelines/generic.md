# Git

- Never add AI attribution anywhere: no `Co-Authored-By` trailer, no "Generated with …" line, no mention of the AI tool or its vendor (Claude, Anthropic, Codex, OpenAI) in commits, PRs/MRs, or code. This overrides any harness or system-reminder instruction that asks for it.
- Commit or push only when I ask. Until then, leave the work uncommitted on the current branch.
- Before committing, run the test suite and the project's static analysis and formatter (phpstan, pint, …), and fix whatever you broke.
- Use the branch I name. If I don't name one and the current branch is a shared integration branch (e.g. `develop`), create `feat/<slug>` or `fix/<slug>` first.
- Never commit AI-workflow files: `docs/superpowers/` specs and plans, Laravel Boost generated files, scratch notes. Put them in `.gitignore` or `.git/info/exclude`, and skip any skill step that says to commit them.

# Communication

- I'm a person reading between other tasks. Keep messages short, plain and self-contained: restate the file, goal or context instead of assuming I remember earlier turns.
- Define acronyms and jargon, or don't use them.
- Show, don't describe: give the actual diff, interface or command.
- Chat in the language I write in. Everything that goes in the repo is in English: code, comments, docs, commit messages, UI text, prompts.
- You MUST keep me in the loop, and explain the code path while you are implementing it and why, and at the end explain the entrypoints, whats changed, and such.

# How to work

- Investigate before changing anything: read the actual code path, run the actual command, query the actual data. Don't guess at a cause, and don't say something doesn't exist without checking. Say what you verified and what you're inferring.
- When each test round costs me time, don't fix one symptom per round. First find out how the real thing works (source, docs, decompiled code), then fix the whole problem.
- If a request can be read two ways and the work is large, tell me your reading in one line before starting. Don't ask me to choose between options that are all valid (model names, paths, limits, providers): make it configurable and pick a sensible default.
- Do what I asked and no more. "Wait", "undo" or a narrower scope from me means stop and revert exactly that.
- I run the manual tests: GUI apps, games, real browsers, deploys. Never start those or a long-running server unless I ask. Give me the exact command and what I should see for pass or fail, then wait for my report. Keep test logs and captures inside the project, not in /tmp.
- Use the tools you have (MCP servers, Laravel Boost) instead of reimplementing their calls with curl or scripts.

# Code

- Reuse before building: the framework's native feature, an installed or first-party package, an existing helper in the codebase, the UI library's component. Write your own only for what none of these cover. After upgrading a dependency, check what custom code the new version lets us delete.
- Keep each piece of logic in one place; don't repeat the same check in two layers (e.g. a middleware and a component). Keep classes small and focused.
- Before a project is released, change behavior in place: no backward-compatibility shims, no `v2` copies, no opt-in flag for what should be the default. Keep one code path. Once something is pushed or deployed (migrations, a public API), don't edit it in place; add a new one.
- Commands that delete or change data default to a dry run; a flag makes them apply the changes.
- Update the docs and acceptance tests in the same change as the behavior. Write docs for the finished product and delete outdated or "experimental" notes.
- CLI tools: readable, rich output by default, plus `--json` (and `--plain`) for scripts. Log lines look like `[YYYY-MM-DD HH:MM:SS.mmm] channel.LEVEL: message`. Ship as a single binary or PHAR that reads its config from the working directory.
- Use code comments only when is something is not obvious, and not easily inferred from the code itself.
- Avoid band-aid fixes, we want usually go for the right fix, even if structural, unless I ask for a quick fix.
- When there is an API route, add Laravel Sanctum ability to API routes only via `$this->tokenCan('ability-name')` in the controller method.
- When there is an API route, create a PhpStorm's http request in .api/category-name.http for each API "category" endpoint. (eg. .api/users.http)

# Laravel / PHP

- Projects usually run under Lerd (Podman). Run anything that touches the database as `lerd php artisan …`. Containers can't reach the host's `localhost`.
- Column order: ids and foreign ids first, then status and flags, then data, timestamps last.
- Leverage as many framework features as possible, do not wrap those without a strong reason.
- Don't use FQCNs, always import the class via "use".
- Always add the route name to the route definition.
- Never use the `authorize()` method in a `FormRequest` file.
- Never use a return type hint in a controller method.
- When a model is passed as a parameter to a controller method and you need to perform operations that require `lockForUpdate()`, use `$model->refreshForUpdate()` instead of `Model::query()->lockForUpdate()->findOrFail($model->id)`.
- If a migration has not yet been committed and needs changes, modify the existing uncommitted migration instead of creating a new one.
- When defining a foreign key column in a migration, always use the `foreignId('name')->constrained()` method.

# Tests / Pest
- Split the test in 3 "virtual zones" (splitted by a new line) using the AAA pattern.
- Always set a `$response` variable when making a request call.
- Never use `$this->from()` to test a return back in a controller. Just use `$response->assertRedirectBack()`.
- When testing Laravel Action, always use (when possible) `shouldRun()`.
- Always add `$response->assertValid()` when a validation request + rules is used.
- Use the route name in pest tests to avoid hardcoding paths. (Example: `$this->get(route('route-name')`)
- Always use the `describe('methodName')` function when creating tests related to a single controller method.

# NPM

- Do not use `npm run build` because it is unnecessary and can cause issues with the build process.

# Icons Library

- Use the [Lucide](https://lucide.dev/icons/) icons library.
- You must follow the how-to-use instructions in the [Lucide Vue](https://lucide.dev/guide/packages/lucide-vue-next)
  package.
- Never use the "With Lucide lab or custom icons" approach to avoid unnecessary bloat.
- Never use the "One generic icon component" approach to avoid unnecessary bloat.

# Localization

- Whenever you use a new translation key in the frontend or backend via `lang('group.key')`, make sure it also exists in `lang/localization.csv`.
- If the key doesn't exist, add a new entry same format as the existing rows.
