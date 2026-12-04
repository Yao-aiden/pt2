---
course_name: Web Development
course_code: TTTM2113
date: 2026-12-04
status: 已按指导复核并补充获准的会话启动；线上正常功能复测通过
---

# TTTM2113 Web Development — PT2

依据 2026 年 12 月 4 日读取的[老师 PT2 指导](http://lrgs.ftsm.ukm.my/project/pt2.html)逐段复核。

线上入口为 http://lrgs.ftsm.ukm.my/users/a215501/pt2/ ，个人主页已连接该入口。课程目录的 `pt2` 是本次复核源文件，XAMPP 的 `htdocs/pt2` 和学校服务器已同步本次代码修正。GitHub 副本使用原有的本地数据库配置，连接学校数据库时通过环境变量 `PT2_DB_PASSWORD` 读取密码。

## 指导代码对照

- `index.php` 仅在老师原码开头补充用户明确批准的一行 `session_start();`。`core/controller.php`、`core/identifier.php` 使用老师原码。数据库类只替换账号配置，移除了额外的模拟预处理和字符集设置。
- ProductController 的所有方法与指导代码一致。ProductModel 除学号替换，以及 Design Style 必需的文字参数绑定外，与指导方法一致。
- OrderModel、OrderDetailModel、OrderDetailController 和 `orderdetails.php` 与指导代码一致，仅在需要的表名中替换学号。
- OrderController 原有方法保持指导写法，只增加老师第 14 节要求的 `invoice()`。
- `orders.php` 只将老师要求的发票链接改为 MVC 地址。商品列表移除了额外的行变量改写。
- Customers 和 Staffs 的 CRUD 依照 Products 的相同结构完成，移除了额外的 FormController、验证方法和重定向。其余原有显示结构保留。
- `.htaccess` 与当前指导第 16 节的代码一致，只替换学号。XAMPP 副本的 RewriteBase 为 `/pt2/`。
- 沿用 PT1 的 Uiflow 主题、Type 和 Design Style。老师明确允许按商品类型调整这两个字段，因此 Design Style 在数据库中为 VARCHAR，模型用字符串绑定。价格为 FLOAT，明细中的订单编号为 VARCHAR，与指导相同。五张表只保留主键。

## 功能复核

本次线上检查通过首页、五个模块的页面、20 张商品图片、商品/客户/员工/订单的正常增删改查、编辑回填和发票金额。明细新增、修改、删除的数据库结果也已核对。专用测试记录已经清理，现有五张表记录数恢复为 20、20、10、10、20。

**已修复获准的会话启动问题。** 用户于 2026 年 12 月 4 日确认补充会话启动。仅在入口 `index.php` 的 PHP 开始标记后加入 `session_start();`，老师提供的其余入口代码及 OrderDetailController 均保持原样。课程目录、XAMPP 与学校服务器已同步。线上复测确认明细新增、修改和删除后均能重新显示正确订单，发票金额正确，专用测试记录已清理。本次所有其他 PHP 文件的哈希与补充前一致。

浏览器工具不可用，桌面、手机视觉效果及打印预览仍未核对。当前已完成正常 HTTP 功能复测，视觉及实际打印效果仍待检查。详细机器检查结果见 `verification.json`。仓库的 `check_pt2.py` 可复查正常操作流程。它会新增并清理测试记录，请用本地测试数据库运行。

本次修改前的课程目录、XAMPP 和服务器文件已备份到课程目录下 `服务器整理备份/2026-12-04-pt2-audit/`。
