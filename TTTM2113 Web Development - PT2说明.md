---
course_name: Web Development
course_code: TTTM2113
date: 2026-11-19
status: 已实现并上传，HTTP 功能测试通过，浏览器视觉检查待完成
---

# TTTM2113 Web Development — PT2

按[老师 PT2 教程](http://lrgs.ftsm.ukm.my/project/pt2.html)复用 PT1 的 Uiflow Bootstrap 布局与 Lab 7 的 PHP MVC 框架。

- 线上入口为 http://lrgs.ftsm.ukm.my/users/a215501/pt2/ ，个人主页已加入 PT2 链接。
- XAMPP 入口为 http://localhost/pt2/ 。本地数据库使用独立的 `pt2_a215501`，学校数据库使用本人账号的 `a215501`。
- `database.sql` 含五张带学号后缀的表及演示数据，适用于首次建表。已有数据库不要重复导入。
- 课程目录的 `.htaccess` 使用学校服务器路径 `/users/a215501/pt2/`。XAMPP 副本使用 `/pt2/`。

## 已完成

Products、Customers、Staffs、Orders、Order Details 的增删改查、动态数量、编辑回填、商品图片、订单关联查询、订单删除事务及 Invoice 页面均已实现。发票显示订单、客户、员工、明细、小计和总金额，并提供 Print 按钮。

商品沿用 PT1 的 Type 和 Design Style 字段。Design Style 在数据库中保存为文字，保留老师示例的字段名 `fld_product_year`。复用 PT1 的 20 张商品图片，文件名与数据库对应。界面使用 Bootstrap 5，未添加自定义 CSS。

前两个商品名称和价格沿用 PT1。其余商品名称参考现有图片内容，价格、数量等为演示数据。客户、员工和订单使用老师教程的示例数据。

PT2 按老师教程使用 `FLOAT` 存商品价格，订单明细的 `fld_order_num` 使用 `VARCHAR(255)`。学校数据库和安装 SQL 均按示例仅保留主键。修改或删除已经被旧订单引用的商品、客户或员工编号，会影响旧订单的关联显示。2026-11-22 对齐老师示例后，商品和订单操作直接调用控制器的列表方法。订单明细按老师的示例使用 PHP session 记住当前订单。同一浏览器开两张订单时，操作后的页面会显示最近打开的订单。

## 验证

本地隔离数据库通过正常 HTTP 入口测试，覆盖全部模块、20 张图片、增删改查、重复编号拒绝、编辑编号、发票金额和测试记录清理。对齐老师示例后重新运行这些检查，并核对上传文件及主要线上页面。

学校 Apache 的相对重写最初返回 400，补充 RewriteBase 后，完整线上流程测试通过。原有 Lab 与 PT1 的 277 个本地文件哈希核对一致，上传仅涉及新 PT2 文件夹和主页入口。

可在课程目录运行 `python3 check_pt2.py http://localhost/pt2`。该检查会新增专用演示记录并在结束时清理，线上版本需要网络访问权限。

本次浏览器工具不可用，尚未核对桌面、手机视觉效果及实际打印预览。

## GitHub 副本

Git 历史从实际留存的版本快照恢复，提交日期为补录当天。最早可验证的版本是 2026-11-19 的首次 LRGS 发布版本。后续提交记录 2026-11-22 的 MVC、老师示例及数据库结构调整。

本地运行时，将 `database.sql` 导入 `pt2_a215501`。如数据库账号有密码，请在 PHP 的运行环境中设置 `PT2_DB_PASSWORD`。学校环境也通过此变量提供密码。Apache 的 `RewriteBase` 应和部署路径一致，本地放在 `htdocs/pt2` 时使用 `/pt2/`。
