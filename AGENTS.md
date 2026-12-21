# Agent Instructions

This is the single source of agent instructions for this repository. `CLAUDE.md` only points here — edit this file, not that one.

## Commands

Requires PHP >= 8.2. The library has no runtime dependencies.

```bash
composer install                                   # Install dependencies
vendor/bin/phpunit                                 # Run all tests
vendor/bin/phpunit tests/Model/VerdictTest.php     # One file
vendor/bin/phpunit --filter testWrapsStatusFromSesValue tests/Model/VerdictTest.php  # One method
vendor/bin/phpstan analyse                         # Static analysis (level 8)
vendor/bin/php-cs-fixer fix                        # Apply code style (@Symfony)
composer validate --strict --no-check-lock         # Check composer.json as CI does
```

Composer script shortcuts: `composer test` (phpunit), `composer stan` (phpstan analyse), `composer cs` (php-cs-fixer fix).

PHPUnit is configured strictly (`phpunit.xml`): `requireCoverageMetadata=true`, `failOnRisky=true`, `failOnWarning=true`. Every test class needs a `#[CoversClass]` (or equivalent) attribute or the suite fails. `beStrictAboutCoverageMetadata=true` also marks a test risky (and fails it) when it executes a class not listed in `#[CoversClass]` or `#[UsesClass]`, but only when coverage is collected. Without pcov or Xdebug a local `vendor/bin/phpunit` cannot catch this; only the CI Coverage job does. Before pushing, list every class a test touches in `#[UsesClass]`, including `Payload`, nested models, and `InvalidPayloadException` in any test that expects an exception, and catch any misses locally with Xdebug (installed via Homebrew, `shivammathur/extensions/xdebug@8.6`): `XDEBUG_MODE=coverage vendor/bin/phpunit --coverage-text`. Run that before pushing any change that adds or edits tests; without `XDEBUG_MODE=coverage` PHPUnit finds no coverage driver.

`phpstan-baseline.neon` is currently empty. New code must pass level 8 without adding to it. If a baseline entry ever exists and you fix it, regenerate the baseline with `vendor/bin/phpstan analyse --generate-baseline=phpstan-baseline.neon`.

PHP-CS-Fixer supports PHP syntax only up to 8.5 and recommends running on the project's minimum PHP (8.2), which is what CI uses. Locally, run it under PHP 8.2–8.5 (e.g. `/opt/homebrew/opt/php@8.5/bin/php vendor/bin/php-cs-fixer fix`); a `vendor/` installed under a newer PHP may not load on 8.2.

CI (`.github/workflows/ci.yml`) runs three parallel jobs: tests on PHP 8.2–8.6 with lowest and highest dependencies; lint (`composer validate`, `composer audit`, PHPStan, PHP-CS-Fixer); and coverage (pcov). Coverage goes to the job summary and a sticky PR comment, and the reports are uploaded as an artifact.

## Development Process

**TDD is mandatory.** Every feature or bug fix follows red → green → refactor:
1. Write a failing test first and confirm it fails for the right reason.
2. Write the minimal source code to make it pass.
3. Refactor with the suite green.

For type or docblock fixes, PHPStan is the test: removing the baseline entry is the red step.

Because coverage metadata is enforced, a new class starts with its test class carrying `#[CoversClass]`.

**Never commit directly to `main`.** All changes go through a branch and pull request, one PR per independent change.

## Architecture

Plain PHP value objects for Amazon SES notification payloads (namespace `Bangpound\Ses\`, PSR-4 from `src/`). Models live in `src/Model/`; constructor parameters mirror the JSON field names AWS sends.

Two top-level payload shapes share `Mail` (identity feedback notifications parse as `Event`):

- **`Event`** — SES event publishing. `eventType` plus `Mail`, and one nullable per-type object: `Bounce`, `Complaint`, `Delivery`, `Send`, `Reject`, `Open`, `Click`, `RenderingFailure` (the `failure` field), `DeliveryDelay`, `Subscription`. Each per-type class models the matching SES object's fields; list fields hold nested recipient classes (`BouncedRecipient`, `ComplainedRecipient`, `DelayedRecipient`), and `Subscription` holds `TopicPreferences` → `TopicSubscriptionStatus`. `Send` is intentionally empty: SES documents the send object as always empty.
- **`ReceivedEmail`** — SES email receiving. `notificationType`, `Receipt`, `Mail`, and optional raw `content`. `Receipt` holds the receipt-rule `Action` and five verdicts (`SpamVerdict`, `VirusVerdict`, `SpfVerdict`, `DkimVerdict`, `DmarcVerdict`), each a subclass of abstract `Verdict` wrapping the `Verdicts` string enum (`PASS`, `FAIL`, `GRAY`, `PROCESSING_FAILED`).

`Mail` carries the original message metadata: `destination`, `headers` (list of `Header` name/value pairs), and `CommonHeaders` (parsed `from`/`to`/`subject`/etc.). `sourceArn` and `sendingAccountId` appear in event-publishing records and identity feedback notifications; `tags` only in event-publishing records; `sourceIp` and `callerIdentity` only in identity feedback notifications. All five are optional (null when absent, and always null on received mail).

Models are `readonly class` with promoted constructor properties (subclasses of `Verdict` must be `readonly` too). New model classes follow the same style.

### Building models from JSON

Every model has `public static function fromArray(array $data): self` (`Verdict::fromArray` returns `static`) that reads its own keys and calls the nested models' `fromArray`. Top-level entry points are `Event::fromArray()` (accepts `eventType` for event publishing or `notificationType` for identity feedback notifications) and `ReceivedEmail::fromArray()`. `Event::fromArray()` requires the per-type object for every known type (unknown types pass) and rejects `notificationType` "Received"; `ReceivedEmail::fromArray()` requires `notificationType` "Received".

- Typed key access goes through `src/Payload.php` (`@internal`): `Payload::string/int/bool/dateTime/stringList/object/objectList/stringListMap` throw `Exception\InvalidPayloadException` for a missing key or wrong type; `optional*` variants return `null` for a missing or null key. Use these rather than reading `$data[...]` directly so PHPStan level 8 stays clean.
- Nested models are built through `Payload::nested/optionalNested/nestedList/optionalNestedList(data, key, Model::fromArray(...))`, never by calling a nested `fromArray` directly. These catch `InvalidPayloadException` and rethrow `$e->withPrefix(key)` (or `key[index]`), so the exception's `path` is the full dotted path from the payload root (`bounce.bouncedRecipients[1].emailAddress`), its message is `<enclosing path>: <leaf message>`, and each level is kept as `previous`.
- A field is required in `fromArray` exactly when the constructor parameter is non-nullable. If a real payload omits a "required" field, make the model nullable first (with a test), don't default it in `fromArray`. Exceptions: absent list fields (`to`, `from`, `headers`) become `[]`, and `CommonHeaders.date` is null when the Date header is not a parseable RFC 2822 date.

### Test fixtures

`tests/fixtures/{events,receiving,notifications}/*.json` are the example payloads copied verbatim from the AWS SES docs (event publishing, email receiving, identity feedback notifications). Load them with `Fixtures::json('events/bounce')` (`tests/Model/Fixtures.php`). Every model test asserts against these rather than hand-written payloads, and new fields should be verified against them.

## Issue tracking

This project uses **bd** (beads) for issue tracking. Run `bd prime` for full workflow context.

> **Architecture in one line:** Issues live in a local Dolt database
> (`.beads/dolt/`); cross-machine sync uses `bd dolt push/pull` (a
> git-compatible protocol), stored under `refs/dolt/data` on your git
> remote — separate from `refs/heads/*` where your code lives.
> `.beads/issues.jsonl` is a passive export, not the wire protocol.
>
> See [sync-concepts](https://github.com/gastownhall/beads/blob/main/docs/core-concepts/sync-concepts.md)
> for the one-screen overview and anti-patterns (don't treat JSONL as the
> source of truth; don't `bd import` during normal operation; don't
> reach for third-party Dolt hosting before trying the default).

## Quick Reference

```bash
bd ready              # Find available work
bd show <id>          # View issue details
bd update <id> --claim  # Claim work atomically
bd close <id>         # Complete work
bd dolt push          # Push beads data to remote
```

## Non-Interactive Shell Commands

**ALWAYS use non-interactive flags** with file operations to avoid hanging on confirmation prompts.

Shell commands like `cp`, `mv`, and `rm` may be aliased to include `-i` (interactive) mode on some systems, causing the agent to hang indefinitely waiting for y/n input.

**Use these forms instead:**
```bash
# Force overwrite without prompting
cp -f source dest           # NOT: cp source dest
mv -f source dest           # NOT: mv source dest
rm -f file                  # NOT: rm file

# For recursive operations
rm -rf directory            # NOT: rm -r directory
cp -rf source dest          # NOT: cp -r source dest
```

**Other commands that may prompt:**
- `scp` - use `-o BatchMode=yes` for non-interactive
- `ssh` - use `-o BatchMode=yes` to fail instead of prompting
- `apt-get` - use `-y` flag
- `brew` - use `HOMEBREW_NO_AUTO_UPDATE=1` env var

<!-- BEGIN BEADS INTEGRATION v:1 profile:minimal hash:46cd31e7 -->
## Beads Issue Tracker

This project uses **bd (beads)** for issue tracking. Run `bd prime` to see full workflow context and commands.

### Quick Reference

```bash
bd ready              # Find available work
bd show <id>          # View issue details
bd update <id> --claim  # Claim work
bd close <id>         # Complete work
```

### Rules

- Use `bd` for ALL task tracking — do NOT use TodoWrite, TaskCreate, or markdown TODO lists
- Run `bd prime` for detailed command reference and session close protocol
- Use `bd remember` for persistent knowledge — do NOT use MEMORY.md files

**Architecture in one line:** issues live in a local Dolt DB; sync uses `refs/dolt/data` on your git remote; `.beads/issues.jsonl` is a passive export. See https://github.com/gastownhall/beads/blob/main/docs/core-concepts/sync-concepts.md for details and anti-patterns.

## Agent Context Profiles

The managed Beads block is task-tracking guidance, not permission to override repository, user, or orchestrator instructions.

- **Conservative (default)**: Use `bd` for task tracking. Do not run git commits, git pushes, or Dolt remote sync unless explicitly asked. At handoff, report changed files, validation, and suggested next commands.
- **Minimal**: Keep tool instruction files as pointers to `bd prime`; use the same conservative git policy unless active instructions say otherwise.
- **Team-maintainer**: Only when the repository explicitly opts in, agents may close beads, run quality gates, commit, and push as part of session close. A current "do not commit" or "do not push" instruction still wins.

## Session Completion

This protocol applies when ending a Beads implementation workflow. It is subordinate to explicit user, repository, and orchestrator instructions.

1. **File issues for remaining work** - Create beads for anything that needs follow-up
2. **Run quality gates** (if code changed) - Tests, linters, builds
3. **Update issue status** - Close finished work, update in-progress items
4. **Handle git/sync by active profile**:
   ```bash
   # Conservative/minimal/default: report status and proposed commands; wait for approval.
   git status

   # Team-maintainer opt-in only, unless current instructions forbid it:
   git pull --rebase
   bd dolt push
   git push
   git status
   ```
5. **Hand off** - Summarize changes, validation, issue status, and any blocked sync/commit/push step

**Critical rules:**
- Explicit user or orchestrator instructions override this Beads block.
- Do not commit or push without clear authority from the active profile or the current user request.
- If a required sync or push is blocked, stop and report the exact command and error.
<!-- END BEADS INTEGRATION -->

<!-- BEGIN BEADS CODEX SETUP: generated by bd setup codex -->
## Beads Issue Tracker

Use Beads (`bd`) for durable task tracking in repositories that include it. Use the `beads` skill at `.agents/skills/beads/SKILL.md` (project install) or `~/.agents/skills/beads/SKILL.md` (global install) for Beads workflow guidance, then use the `bd` CLI for issue operations.

### Quick Reference

```bash
bd ready                # Find available work
bd show <id>            # View issue details
bd update <id> --claim  # Claim work
bd close <id>           # Complete work
bd prime                # Refresh Beads context
```

### Rules

- Use `bd` for all task tracking; do not create markdown TODO lists.
- Run `bd prime` when Beads context is missing or stale. Codex 0.129.0+ can load Beads context automatically through native hooks; use `/hooks` to inspect or toggle them.
- Keep persistent project memory in Beads via `bd remember`; do not create ad hoc memory files.

**Architecture in one line:** issues live in a local Dolt DB; sync uses `refs/dolt/data` on your git remote; `.beads/issues.jsonl` is a passive export. See https://github.com/gastownhall/beads/blob/main/docs/core-concepts/sync-concepts.md for details and anti-patterns.
<!-- END BEADS CODEX SETUP -->
