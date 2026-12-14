# lockrot’s package update test

This independent [Commitkin](https://www.commitkin.com) demo runs an existing lockrot test against [Composer #13100](https://github.com/composer/composer/pull/13100) in [demo-composer](https://github.com/commitkin/demo-composer). Neither upstream project sponsors this replay.

The [original test](https://github.com/somework/lockrot/blob/c785b0f8f8fab4af1a90f82c043af960e8f4a237/tests/Unit/Solver/ComposerSolverTest.php#L26-L35) asks what would happen if acme/lib moved from 1.0.0 to ^1.1. It checks the entire install plan for acme/lib 1.2.0 and acme/zeta 1.0.0. The fixtures supply versions in memory. No packages are fetched by the test.

```sh
vendor/bin/phpunit --filter testAnUpdateInstallsTheNewestReleaseThatTheConstraintAdmitsAndItsNewDependencyByName tests/Unit/Solver/ComposerSolverTest.php
```

## What ran

We used the MIT-licensed source, manifest and unchanged test file and ArrayVersionSource from [c785b0f8f8fa](https://github.com/somework/lockrot/tree/c785b0f8f8fab4af1a90f82c043af960e8f4a237), the parent of [lockrot #151](https://github.com/somework/lockrot/pull/151) on the 0.14 integration branch. GitHub distribution archives omit tests, so we restored those two files from Git. The focused PHPUnit configuration adds a shutdown observer to report the files actually loaded. We ran one method, without the rest of the suite, plugin host or CLI oracle.

This revision has no root lock. In a disposable Composer 2.11.3 image we resolved the original manifest with composer/composer constrained to 2.10.3 for that update only. Historical package selection required allowing versions now subject to advisories during lock reconstruction. Scripts and plugins stayed disabled. We froze the other 74 packages, including PHPUnit 11.5.58. Use this lock only for isolated historical testing.

Commitkin packages the two source trees offline. Its runner verifies every installed library file against the ZIP, checks the remaining dependency graph and runs each attempt in a fresh offline container. Both source builds use the lock label 2.10.3 and report 2.11.999-dev+source. The installer stays at CLI 2.11.3.

## Separate control

In a fresh copy, copy only demo/fix/SolverInputs.php and demo/fix/PolicyRemovals.php over src/Solver/ before running the same command on the candidate ZIP. Both files come from [a6b73d6b59a6](https://github.com/somework/lockrot/tree/a6b73d6b59a68743069bb0328d857c6ae2027cca/src/Solver). The adapter detects the available methods on Composer’s internal pool. This excludes the broader catch in ComposerSolver and all test changes from #151. A pass requires the original install plan.
