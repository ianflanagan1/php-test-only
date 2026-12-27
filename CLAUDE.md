# php-test-only

The attribute `#[TestOnly]`, which marks a class as code no program runs, only tests: a fake when it implements a port, and test support otherwise, such as php-value-equality's `EqualityAssertion`. It declares nothing and does nothing; only the checks read it.

## Checks

Every linter, analyzer and unit test runs from the git pre-commit hook,
`.githooks/pre-commit`, which `task setup` turns on. It runs `task
pre-commit`, the fast local gate, which adds what the fixers changed to the
commit. That task refuses to run while the working tree has unstaged changes
or untracked files, so commit with `git add -A && git commit -m "…"`, and
stage everything before running it by hand. No Claude
Code hook checks this project.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix` | Every fixer, fixes applied: `composer install`, Rector (the PHP-version set and name-all-arguments) and Pint. Fails only when a tool errors, never on a finding it can't fix |
| `fix:check` | The same without fixing: Rector `--dry-run` and Pint `--test`; fails if either would change a file |
| `lint` | The project's own rules: `composer validate`, the pinned PHP, `php-ianf-strict-baseline verify`, no comment that turns a check off, no tool settings of the project's own, and `coupled` |
| `analyze` | PHPStan (level 10, with php-ianf-strict-baseline's rules), deptrac and `composer audit` |
| `test:unit` | PHPUnit, every test not in the `integration` group |
| `test:all` (alias `test`) | PHPUnit, every test |
| `test:mutation` | Infection over `src/`, at 100% MSI and 100% covered MSI |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, in that order, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`, `test:mutation`; for CI, and changes nothing |

## Tools

The tools, tasks and settings come from php-preset-ianf-strict-2
(`~/projects/php/presets/php-preset-ianf-strict-2`): `composer.json` requires it in
`require-dev`, `devbox.json` includes its `plugin.json`, and each task in
`Taskfile.yml` runs the preset's task of the same name from its
`Taskfile.project.yml`. The architecture, PHPStan and Pint rules are
php-ianf-strict-baseline's, which the preset requires; its README sets out the
roles and the rules. Change a check there, not here: the project has no
`phpstan.neon`, `deptrac.yaml`, `pint.json` or `phpunit.xml`, and `lint` refuses
them. The tools keep their caches in `cache/`, which `.gitignore` ignores;
`php-ianf-strict-baseline verify` fails without the line.

The preset isn't published yet, so `composer.json` names its checkout through
`$HOME` in a path repository, which Composer expands, and Composer links it
into `vendor/`: a change to the preset takes effect here at once.
`composer.lock` records the expanded path.

## Layout

- `src/Core/`: the attribute, in php-ianf-strict-baseline's core layer, beside the value code that fakes and test support may both reference. It has no tests: it declares nothing and nothing runs it

## Decisions made

- A class that no program runs, only tests, says so with the attribute `#[Core\TestOnly]`, which declares nothing and which only the checks read: a fake when it implements a port, and test support otherwise. php-value-equality's `Testing\EqualityAssertion` carries it. It is in `Core/`, as php-result-object's `Value` is, since fakes and test support may both reference value code. The code can't show which code is meant to call it, so the attribute says it, and the role no longer comes from who references the class. Until php-ianf-strict-baseline has the check that reads it, its `Fake` and `Testing` layers still tell these classes by directory.

Parallel agent sessions each work in a slot of the agent worktree pool
(`task agent:start`; see `~/projects/go/agent-worktrees/README.md`), configured by
`.config/agent-worktrees.toml`. A slot is at `~/agent-worktrees/php/php-test-only/slot-NN`,
so a path to anything outside the repository must not be relative:
`devbox.json` and `composer.json` both name the preset through `$HOME`, and each slot installs its own `vendor/` from `composer.lock`.

@~/projects/go/agent-worktrees/AGENT.md

## Depends on a repository being phased out

php-ianf-strict-baseline is being phased out, replaced by the PHP preset. This project still depends on it through the preset: `lint` runs `php-ianf-strict-baseline verify`, PHPStan runs its rules, and `composer.json` lists its GitHub repository, which Composer needs to install it. When its rules move into the preset or a package of their own, drop the repository entry here and follow the preset's new release.
