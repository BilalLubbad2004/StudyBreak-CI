# Laravel CI lab report

StudyBreak-CI calculates break lengths for study sessions. GitHub Actions runs the style check before PHPUnit on pushes and pull requests.

| Run | Observation | Resolution |
| --- | --- | --- |
| [1](https://github.com/BilalLubbad2004/StudyBreak-CI/actions/runs/47162637961) | GitHub rejected line 33 of the YAML before any job started. | Put the PHP coverage command in a literal block so its colon is parsed as shell text. |
| [2](https://github.com/BilalLubbad2004/StudyBreak-CI/actions/runs/47163404591) | PHP CS Fixer returned exit code 8 for a trailing blank line in tests/PlannerTest.php. Tests were skipped because they depend on style. | Removed the extra blank line and pushed again. |
| [3](https://github.com/BilalLubbad2004/StudyBreak-CI/actions/runs/47163754605) | Both jobs passed. The Clover report recorded 9 of 9 executable statements covered (100%) across app and routes. | The 70% coverage gate passed. |

![Invalid workflow](01-workflow-error.png)
![Style failure](02-style-error.png)
![Successful workflow](03-success.png)
![Coverage result](04-coverage.png)
