# mergetest

一个用于练习 GitHub Issue、Pull Request 和 CI 联动流程的极简 PHP 项目。

## 项目结构

- `src/Greeting.php`：生成问候语的简单 PHP 类。
- `index.php`：示例入口。
- `.github/workflows/php-syntax.yml`：在 Ubuntu 环境检查 PHP 语法。

## 本地运行

需要 PHP 8.2 或更高版本：

```bash
php index.php
```

输出：

```text
Hello, Actions!
```

检查所有 PHP 文件的语法：

```bash
find . -name '*.php' -print0 | xargs -0 -n1 php -l
```

## 练习 Issue、PR 与 CI 联动

1. 创建一个 Issue，描述要修改的内容，例如调整问候语。
2. 从 `main` 创建功能分支，并在提交信息中使用 `Refs #<Issue编号>` 关联 Issue。
3. 推送功能分支并创建 Pull Request，在描述中使用 `Closes #<Issue编号>`。
4. GitHub Actions 会自动在 Ubuntu 上安装 PHP，并使用 `php -l` 扫描全部 PHP 文件。
5. CI 通过后合并 Pull Request；合并后，关联的 Issue 会自动关闭。

也可以直接修改一个 PHP 文件制造语法错误，用来观察 CI 失败和 PR 检查拦截的效果。
