# MLH Challenge 2: Benchmark Grok Build's Models

Tool: Grok Build CLI 2.0.15 (`~/.local/bin/grok`), run headless (`-p`) on a Linux x86_64 box, PHP 8.4.28.
Date: December 10, 2026, about 01:15 IST.

## Prompt (identical for every model)

```
Write a PHP function `isValidIndianPinCode(string $pin): bool` that validates an Indian PIN code, and a small test script (no PHPUnit) that checks valid and invalid cases and prints PASS/FAIL for each. Return only the code in two PHP code blocks: one for the function file `pincode.php`, one for the test file `test_pincode.php`.
```

The challenge suggests prompts like "write a function that reverses a string". I used a small validation function instead so the output could be run and checked automatically.

CLI flags used for the recorded run:
`grok -m <model> --no-memory --max-turns 8 --always-approve -p "<prompt>"`

## Models

Three Grok models from `grok models`: **grok-4.7** (the default), **grok-4.6** and **grok-4.5**. Each ran once, in its own folder (`grok-4.7/`, `grok-4.6/`, `grok-4.5/`).

## Results

| Model | Wall time | Model calls | Total tokens | How it answered | Files written to disk by the model | Test cases in its own test | Its own test result | Same neutral 16-case check (my test set) |
|---|---|---|---|---|---|---|---|---|
| grok-4.7 | 28.5 s | 1 | 19,853 | Printed both code blocks in its reply | No. I copied the two code blocks out of its reply into files | 16 | 16/16 PASS | 15/16 |
| grok-4.6 | 36.9 s | 4 | 77,825 | Created the files, ran the tests, edited the test file, then printed the code | Yes (pincode.php, test_pincode.php) | 22 | 21/22, 1 FAIL | 15/16 |
| grok-4.5 | 19.0 s | 4 | 71,873 | Created the files, ran the tests, then printed the code | Yes (pincode.php, test_pincode.php) | 15 | 15/15 PASS | 15/16 |

Wall time is the full CLI run, measured with bash `time`. Token counts come from `grok usage <session-id>`.

**The one shared failure:** all three validators use the same regex, `/^[1-9][0-9]{5}$/`. In PHP PCRE, `$` also matches just before a trailing newline, so `"110001\n"` is accepted as valid. Adding the `D` modifier or using `\A...\z` fixes it (checked in `_neutral_eval/dmodifier_check.txt`).

**grok-4.6 noticed the problem but didn't fix it:** its session shows that it ran its own tests and then said it would "fix the newline invalid case so it uses an actual newline instead of a literal `\n`". It changed the test data, not the validator. Its test still fails on `"110001\n"`.

## Pros and cons per model

### grok-4.7
- Pros: followed the "return only the code" instruction and printed exactly two PHP code blocks. Used the fewest model calls (1) and tokens (19,853). Its own 16 tests passed. Clear docblock stating the rules.
- Cons: did not save the files or run its tests, so there was no self-check. Slower than grok-4.5 (28.5 s). Its test output prints only PASS/FAIL and the PIN, not the expected and actual values. Its test has no summary line or exit code. Missed the trailing-newline edge case.

### grok-4.6
- Pros: wrote both files and ran the tests on its own. Wrote the most thorough test set (22 cases, with comments naming real GPOs), including the trailing-newline case, so it was the only model whose own test caught the bug. Output shows expected vs got, has a summary and an exit code.
- Cons: slowest (36.9 s) and most tokens (77,825, 4 calls). It saw the failing newline test but changed the test data instead of fixing the regex, so the bug is still there. More verbose than the prompt asked ("Return only the code").

### grok-4.5
- Pros: fastest (19.0 s). Wrote the files and ran the tests. Clear docblock listing the rules. Test output is tidy, with expected vs actual, a summary and an exit code. All 15 of its own tests passed.
- Cons: used 4 model calls and 71,873 tokens, nearly as many as grok-4.6. Smallest test set (15 cases), with no trailing-newline or leading/trailing-space cases. Same trailing-newline bug.

**Bottom line:** all three produced working, syntactically valid PHP with the same validator logic and the same trailing-newline weakness. They differed in workflow and thoroughness. grok-4.7 was the most economical and followed instructions most closely. grok-4.5 was the fastest. grok-4.6 was the most thorough at testing but didn't fix the bug it found.

## Setup notes (earlier attempts)
- Attempt 1 (`--max-turns 1`, default permissions) and attempt 2 (`--permission-mode acceptEdits`) failed for grok-4.6 and grok-4.5 in headless mode. They tried to write `pincode.php`, and the headless run couldn't ask for approval ("permission required ... a headless run cannot ask for approval"; attempt 1 grok-4.6: "Max turns reached"). grok-4.7 answered in its reply and worked both times. Those logs are in `_attempt1_restricted/` and `_attempt2_acceptEdits/`.
- The recorded benchmark is attempt 3, with `--always-approve` and 8 turns, the same settings for all three models.

## Grok Build usage
- Before: 16.078% of the weekly limit (Premium plan).
- After: 16.511%.
- That is about +0.43 percentage points for all runs, well under the 75% cap.

## Files
- `prompt.txt`: the prompt
- `grok-4.x/response.txt`: exact model reply; `timing.txt`: wall time; `pincode.php`, `test_pincode.php`: generated code; `test_output.txt`: output of running its own test
- `common_cases.php`, `_neutral_eval/eval_*.txt`: the neutral cross-model check
- `benchmark.png`: screenshot of the results
- `submission.txt`: text for MLH
