-- TTTM2113 Web Development PT2. Sample data for Uiflow.

CREATE TABLE `tbl_products_a215501` (
  `fld_product_num` varchar(255) NOT NULL,
  `fld_product_name` varchar(255) NOT NULL,
  `fld_product_price` decimal(10,2) NOT NULL,
  `fld_product_brand` varchar(255) NOT NULL,
  `fld_product_condition` varchar(255) NOT NULL,
  `fld_product_year` varchar(255) NOT NULL,
  `fld_product_quantity` int NOT NULL,
  `fld_product_image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_product_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `tbl_customers_a215501` (
  `fld_customer_num` varchar(255) NOT NULL,
  `fld_customer_name` varchar(255) DEFAULT NULL,
  `fld_customer_gender` varchar(255) DEFAULT NULL,
  `fld_customer_phone` varchar(255) DEFAULT NULL,
  `fld_customer_register_date` date DEFAULT NULL,
  PRIMARY KEY (`fld_customer_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_staffs_a215501` (
  `fld_staff_num` varchar(255) NOT NULL,
  `fld_staff_name` varchar(255) DEFAULT NULL,
  `fld_staff_phone` varchar(255) DEFAULT NULL,
  `fld_staff_email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_staff_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_orders_a215501` (
  `fld_order_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_date` date DEFAULT NULL,
  `fld_staff_num` varchar(255) DEFAULT NULL,
  `fld_customer_num` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`fld_order_num`),
  FOREIGN KEY (`fld_staff_num`) REFERENCES `tbl_staffs_a215501` (`fld_staff_num`) ON UPDATE CASCADE,
  FOREIGN KEY (`fld_customer_num`) REFERENCES `tbl_customers_a215501` (`fld_customer_num`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `tbl_orders_details_a215501` (
  `fld_order_detail_num` int NOT NULL AUTO_INCREMENT,
  `fld_order_num` int NOT NULL,
  `fld_product_num` varchar(255) NOT NULL,
  `fld_order_detail_quantity` int DEFAULT NULL,
  PRIMARY KEY (`fld_order_detail_num`),
  FOREIGN KEY (`fld_order_num`) REFERENCES `tbl_orders_a215501` (`fld_order_num`) ON UPDATE CASCADE,
  FOREIGN KEY (`fld_product_num`) REFERENCES `tbl_products_a215501` (`fld_product_num`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO tbl_products_a215501 VALUES
('P001','Dashboard UI Kit',129,'Uiflow','Dashboard UI Kits','Modern',100,'01-dashboard.png'),
('P002','Landing Page UI Kit',89,'Uiflow','Landing Page UI Kits','Minimalist',100,'02-product.png'),
('P003','Pricing UI Kit',39,'Uiflow','SaaS UI Kits','Corporate',100,'03-pricing.png'),
('P004','Checkout UI Kit',69,'Uiflow','E-commerce UI Kits','Modern',100,'04-checkout.png'),
('P005','Sign-in UI Kit',49,'Uiflow','Authentication UI Kits','Glassmorphism',100,'05-sign-in.png'),
('P006','Blog UI Kit',79,'Uiflow','Blog & Content UI Kits','Minimalist',100,'06-blog.png'),
('P007','Cover UI Kit',59,'Uiflow','Portfolio UI Kits','Creative',100,'07-cover.png'),
('P008','Album UI Kit',49,'Uiflow','Portfolio UI Kits','Bento Grid',100,'08-album.png'),
('P009','Carousel UI Kit',39,'Uiflow','General UI Kits','Modern',100,'09-carousel.png'),
('P010','Heroes UI Kit',59,'Uiflow','General UI Kits','Modern',100,'10-heroes.png'),
('P011','Features UI Kit',49,'Uiflow','General UI Kits','Modern',100,'11-features.png'),
('P012','Headers UI Kit',39,'Uiflow','General UI Kits','Modern',100,'12-headers.png'),
('P013','Sidebars UI Kit',59,'Uiflow','General UI Kits','Modern',100,'13-sidebars.png'),
('P014','Footers UI Kit',29,'Uiflow','General UI Kits','Modern',100,'14-footers.png'),
('P015','Dropdowns UI Kit',29,'Uiflow','General UI Kits','Modern',100,'15-dropdowns.png'),
('P016','Modals UI Kit',39,'Uiflow','General UI Kits','Modern',100,'16-modals.png'),
('P017','List Groups UI Kit',29,'Uiflow','General UI Kits','Modern',100,'17-list-groups.png'),
('P018','Buttons UI Kit',19,'Uiflow','General UI Kits','Modern',100,'18-buttons.png'),
('P019','Breadcrumbs UI Kit',19,'Uiflow','General UI Kits','Modern',100,'19-breadcrumbs.png'),
('P020','Badges UI Kit',19,'Uiflow','General UI Kits','Modern',100,'20-badges.png');
INSERT INTO `tbl_customers_a215501` (`fld_customer_num`,`fld_customer_name`,`fld_customer_gender`,`fld_customer_phone`,`fld_customer_register_date`) VALUES
('C001','Ahmad Faizal','Male','+60123456701','2023-01-15'),
('C002','Siti Nurhaliza','Female','+60123456702','2023-01-22'),
('C003','Lim Wei Jie','Male','+60123456703','2023-02-03'),
('C004','Nur Aisyah','Female','+60123456704','2023-02-18'),
('C005','Rajesh Kumar','Male','+60123456705','2023-03-05'),
('C006','Tan Mei Ling','Female','+60123456706','2023-03-19'),
('C007','Muhammad Hafiz','Male','+60123456707','2023-04-02'),
('C008','Priya Devi','Female','+60123456708','2023-04-21'),
('C009','Wong Chee Keong','Male','+60123456709','2023-05-10'),
('C010','Farah Hanim','Female','+60123456710','2023-05-27'),
('C011','Arun Pillai','Male','+60123456711','2023-06-08'),
('C012','Chong Li Wen','Female','+60123456712','2023-06-23'),
('C013','Ibrahim Hassan','Male','+60123456713','2023-07-11'),
('C014','Kavitha Rani','Female','+60123456714','2023-07-29'),
('C015','Lee Jun Hao','Male','+60123456715','2023-08-14'),
('C016','Nadia Zulkifli','Female','+60123456716','2023-08-30'),
('C017','Suresh Menon','Male','+60123456717','2023-09-12'),
('C018','Ong Su Yin','Female','+60123456718','2023-09-25'),
('C019','Azlan Shah','Male','+60123456719','2023-10-09'),
('C020','Melissa Tan','Female','+60123456720','2023-10-24');

INSERT INTO `tbl_staffs_a215501` (`fld_staff_num`,`fld_staff_name`,`fld_staff_phone`,`fld_staff_email`) VALUES
('S001','Daniel Wong','+60123456801','daniel.wong@example.com'),
('S002','Aminah Yusof','+60123456802','aminah.yusof@example.com'),
('S003','Kumar Selvam','+60123456803','kumar.selvam@example.com'),
('S004','Michelle Chia','+60123456804','michelle.chia@example.com'),
('S005','Hafiz Rahman','+60123456805','hafiz.rahman@example.com'),
('S006','Grace Tan','+60123456806','grace.tan@example.com'),
('S007','Vijay Anand','+60123456807','vijay.anand@example.com'),
('S008','Nurul Izzah','+60123456808','nurul.izzah@example.com'),
('S009','Kevin Ooi','+60123456809','kevin.ooi@example.com'),
('S010','Shalini Nair','+60123456810','shalini.nair@example.com');

INSERT INTO `tbl_orders_a215501` (`fld_order_date`,`fld_staff_num`,`fld_customer_num`) VALUES
('2023-11-01','S001','C001'),
('2023-11-03','S002','C003'),
('2023-11-05','S003','C005'),
('2023-11-08','S004','C007'),
('2023-11-12','S005','C009'),
('2023-11-15','S006','C011'),
('2023-11-19','S007','C013'),
('2023-11-22','S008','C015'),
('2023-11-26','S009','C017'),
('2023-11-30','S010','C019');

INSERT INTO `tbl_orders_details_a215501` (`fld_order_num`,`fld_product_num`,`fld_order_detail_quantity`) VALUES
('1','P001',2),
('1','P007',1),
('2','P004',3),
('3','P011',2),
('4','P002',1),
('4','P015',1),
('5','P008',2),
('6','P013',5),
('6','P014',2),
('7','P016',1),
('8','P010',2),
('8','P018',1),
('9','P019',1),
('9','P003',1),
('10','P005',3),
('10','P006',2),
('10','P009',1),
('2','P012',2),
('5','P017',1),
('7','P020',2);
