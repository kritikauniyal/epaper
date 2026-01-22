-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2026 at 06:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `epaper`
--

-- --------------------------------------------------------

--
-- Table structure for table `download_logs`
--

CREATE TABLE `download_logs` (
  `id` int(11) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `layout_id` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `download_logs`
--

INSERT INTO `download_logs` (`id`, `user_id`, `layout_id`, `created_at`) VALUES
(1, 'ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo', '662572966', '2026-01-19 20:15:32');

-- --------------------------------------------------------

--
-- Table structure for table `editor_drafts`
--

CREATE TABLE `editor_drafts` (
  `id` int(11) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `theme_id` int(11) DEFAULT NULL,
  `page_id` int(11) DEFAULT NULL,
  `theme_html` longtext DEFAULT NULL,
  `adapter` longtext DEFAULT NULL,
  `user_uid` varchar(255) DEFAULT NULL,
  `page_name` varchar(255) DEFAULT NULL,
  `source_file` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` enum('draft','published') DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `editor_drafts`
--

INSERT INTO `editor_drafts` (`id`, `type`, `theme_id`, `page_id`, `theme_html`, `adapter`, `user_uid`, `page_name`, `source_file`, `created_at`, `updated_at`, `status`) VALUES
(1, 'update', 32265, 1, '<style> \r\n <style type=\"text/css\">\r\n .txt {\r\n	font-size:6px;\r\n	line-height:1.4;\r\n}\r\n\r\n \r\n 	.child{\r\n  \r\n    padding:0px;\r\n    text-align: justify;\r\n}\r\n \r\n		.child2{\r\n    float:right;\r\n    padding:0px;\r\n    -moz-columns:2;\r\n	\r\n    -webkit-columns:2;\r\n    text-align: justify;\r\n}\r\n\r\n\r\n.child3{\r\n    float:right;\r\n    padding:0px;\r\n    -moz-columns:3;\r\n    -webkit-columns:3;\r\n    text-align: justify;\r\n}\r\n.child4{\r\n    float:right;\r\n    padding:0px;\r\n    -moz-columns:4;\r\n    -webkit-columns:4;\r\n    text-align: justify;\r\n}\r\n\r\n#mydrag {\r\n	\r\n \r\n  position: absolute;\r\n\r\n \r\n  text-align: right;\r\n \r\n}\r\n\r\n#mydivheader {\r\n \r\n  cursor: move;\r\n  z-index: 10;\r\n  color: #fff;\r\n}\r\n\r\n\r\n  \r\n		 \r\n		   \r\n		   \r\n	</style>\r\n	\r\n	\r\n	   \r\n <div id=\"photo\" class=\"photo_class fonts_94218\" style=\" background-color:#fff; padding:0px; position:relative; margin:0px;  height:770px; width:500px; overflow:hidden;  \">\r\n \r\n <div id=\"\" style=\" color:#000;  background-color:#fff; padding:0px;    \">\r\n<div style=\"margin:0px;   padding:0px; margin-bottom:20px;  text-align:left;\">\r\n\r\n\r\n	<div id=\"t_head1\" style=\"width:100%; \">\r\n\r\n	\r\n	</div>\r\n		<div class=\"sd\" id=\"t_head2\" style=\"display:none; padding:0px;  width:100%;\">\r\n	\r\n	</div>\r\n	\r\n	<div id=\"b_header\">\r\n </div>\r\n<div id=\"epaper_body\">\r\n<table class=\"\" style=\"width:100%; border:none;\" id=\"tab_logic\">\r\n<tbody>\r\n <tr id=\"tab_ds-4484\"><td><div class=\"row\" style=\"width:100%; margin:0; padding:0;\">\r\n            <div onclick=\"Open_layout(this.className)\" class=\"col-3 h_ds-4484_1\" id=\"col_39_3_ds-4484_1_1\" style=\"margin:0; padding:1px;\">\r\n                <div id=\"hcol_ds-4484_1\" class=\"area_hover\">\r\n                    <table style=\"width:100%;\" id=\"col_3_ds-4484_1\"><tbody><tr class=\"area_hover\" onclick=\"Hover(this.id)\" id=\"a_a_677992427\"><td><div id=\"col_style_677992427\">\r\n \r\n \r\n <div style=\"position:relative; \r\n background-color:#eee; border:1px solid #000;text-align:center;\">\r\n \r\n	<div style=\"\">\r\n	\r\n	\r\n <div style=\"padding:1px;\r\n \r\nbackground-color:#333;\r\n\r\n color:#fff;\">\r\n <div id=\"ds_78\" onclick=\"Sds(this.id);\" style=\"font-weight:bold;  font-size:12px;\">MISSING</div>\r\n \r\n </div>\r\n <div style=\"padding-top:2px;\">\r\n <div style=\"background-color:#000; padding:1px;\"></div>\r\n </div>\r\n <div style=\"padding:1px 4px;\">\r\n  \r\n\r\n<div>\r\n    <center><img id=\"fdfdf\" onclick=\"Selecta(this.id);\" src=\"img2/dummy_men.jpg\" style=\"max-width:100%; border:1px solid #000; max-height:100px;\"></center>\r\n</div>\r\n      <div><div id=\"ds_5446\" onclick=\"Sds(this.id);\" style=\"font-size:10px; font-weight:bold;  padding:2px; color:red;\">Person Name</div> </div>\r\n		\r\n		    <div><div id=\"ds_9475\" onclick=\"Sds(this.id);\" style=\"font-size:10px;  padding:2px; color:#000;\">Age: 25yrs, Height: 5.6 feet, Color: Fair, Eyes: Brown, Hair:Black</div> </div>\r\n\r\n\r\n<div style=\"padding:1px;\">\r\n<div style=\"padding:1px; background-color:#b8c2c0; \">\r\n <div id=\"ds_3678\" onclick=\"Sds(this.id);\" style=\"font-weight:bold;  font-size:8px;\">IF YOU HAVE ANY INFORMATION<br>PLEASE CALL ANY BELOW CONTACTS </div>\r\n\r\n</div></div>\r\n\r\n</div>\r\n <div style=\"padding-bottom:2px;\">\r\n   \r\n\r\n\r\n    <div style=\"padding:0px 2px; font-weight:bold; color:#000;\">\r\n         <div><div id=\"ds_2423\" onclick=\"Sds(this.id);\" style=\"font-size:11px;  padding:1px; \">0000000000, 0000000000</div> </div>\r\n\r\n </div>\r\n\r\n\r\n </div>\r\n \r\n \r\n\r\n\r\n   </div>\r\n	 </div>\r\n	 \r\n \r\n	 </div></td></tr><tr class=\"area_hover\" onclick=\"Hover(this.id)\" id=\"a_a_607483087\"><td><div id=\"col_style_607483087\">\r\n \r\n \r\n <div style=\"position:relative; \r\n background-color:#eee; border:1px solid #000;text-align:center;\">\r\n \r\n	<div style=\"\">\r\n	\r\n	\r\n <div style=\"padding:1px;\r\n \r\nbackground-color:#333;\r\n\r\n color:#fff;\">\r\n <div id=\"ds_78\" onclick=\"Sds(this.id);\" style=\"font-weight:bold;  font-size:12px;\">MISSING</div>\r\n \r\n </div>\r\n <div style=\"padding-top:2px;\">\r\n <div style=\"background-color:#000; padding:1px;\"></div>\r\n </div>\r\n <div style=\"padding:1px 4px;\">\r\n  \r\n\r\n<div>\r\n    <center><img id=\"fdfdf\" onclick=\"Selecta(this.id);\" src=\"img2/dummy_men.jpg\" style=\"max-width:100%; border:1px solid #000; max-height:100px;\"></center>\r\n</div>\r\n      <div><div id=\"ds_5446\" onclick=\"Sds(this.id);\" style=\"font-size:10px; font-weight:bold;  padding:2px; color:red;\">Person Name</div> </div>\r\n		\r\n		    <div><div id=\"ds_9475\" onclick=\"Sds(this.id);\" style=\"font-size:10px;  padding:2px; color:#000;\">Age: 25yrs, Height: 5.6 feet, Color: Fair, Eyes: Brown, Hair:Black</div> </div>\r\n\r\n\r\n<div style=\"padding:1px;\">\r\n<div style=\"padding:1px; background-color:#b8c2c0; \">\r\n <div id=\"ds_3678\" onclick=\"Sds(this.id);\" style=\"font-weight:bold;  font-size:8px;\">IF YOU HAVE ANY INFORMATION<br>PLEASE CALL ANY BELOW CONTACTS </div>\r\n\r\n</div></div>\r\n\r\n</div>\r\n <div style=\"padding-bottom:2px;\">\r\n   \r\n\r\n\r\n    <div style=\"padding:0px 2px; font-weight:bold; color:#000;\">\r\n         <div><div id=\"ds_2423\" onclick=\"Sds(this.id);\" style=\"font-size:11px;  padding:1px; \">0000000000, 0000000000</div> </div>\r\n\r\n </div>\r\n\r\n\r\n </div>\r\n \r\n \r\n\r\n\r\n   </div>\r\n	 </div>\r\n	 \r\n \r\n	 </div></td></tr></tbody></table>\r\n                </div>\r\n            </div>\r\n        \r\n            <div onclick=\"Open_layout(this.className)\" class=\"col-9 h_ds-4484_2\" id=\"col_39_9_ds-4484_2_1\" style=\"margin:0; padding:1px;\">\r\n                <div id=\"hcol_ds-4484_2\" class=\"area_hover area_hover_select\" style=\"padding: 2px; border-width: 0.5px; border-style: solid; border-color: rgb(0, 0, 0);\">\r\n                    <table style=\"width:100%;\" id=\"col_9_ds-4484_2\"><tbody><tr class=\"area_hover\" onclick=\"Hover(this.id)\" id=\"a_a_424176121\"><td><div id=\"col_style_424176121\">\r\n\r\n\r\n<style> \r\n.desc_col_2 {\r\n	\r\n  column-count: 2;\r\n  width:100%;\r\n      text-align: justify;\r\n column-gap: 4px;\r\n}\r\n\r\n\r\n\r\n</style>\r\n\r\n\r\n\r\n\r\n \r\n   \r\n   	 <div style=\" color:#000;    width:100%; margin:0px; padding:0px;  \">\r\n		 \r\n	   <div style=\" margin:0px;  padding:0px;  padding-top:5px; \">\r\n	    <div style=\" color:#000;     width:100%; margin:0px; padding:0px;  \">\r\n		  <div class=\" \" style=\" margin:0px;  padding:0px;  \">\r\n		      		\r\n\r\n <div style=\"  color:#000;   padding:5px 10px; line-height:1.2;  text-align:center; font-size:18px;  \" onclick=\"Sds(this.id);\" class=\"f_title\" id=\"txt_1571\">Jennifer Aniston &amp; Cast Took Home Only 16.6% Over The Years  </div>\r\n\r\n  <div style=\"padding-bottom:10px;\">\r\n <center> \r\n<div style=\"background-color:#969675; padding:2px 5px;\">\r\n\r\n <span id=\"ds_1494\" onclick=\"Sds(this.id);\" style=\"  margin-bottom:5px;      line-height:1.1; font-weight:bold; color:#e2e627;  text-align:center;  font-size:10px;  \" class=\"f_title\">टेनिस प्लेयर मर्डर-  </span>\r\n<span id=\"ds_2733\" onclick=\"Sds(this.id);\" style=\"  margin-bottom:5px;      line-height:1.1; font-weight:bold; color:#000;  text-align:center;  font-size:10px;  \" class=\"f_title\">राधिका की नहीं थी एकेडमी:बाप ने पहले कहा था</span>\r\n</div>\r\n \r\n</center>\r\n</div>\r\n<table style=\"width:100%;\">\r\n<tbody><tr>\r\n\r\n<td style=\"padding-right:5px; vertical-align:top; border-right:1px solid #000; \">\r\n 	 \r\n	 \r\n	\r\n\r\n\r\n\r\n	 <div style=\"border-bottom:1px solid #666; \">\r\n	 <table style=\"  padding:0px; margin:0px;  margin-bottom:3px; \"><tbody><tr>\r\n		<td><div spellcheck=\"false\" class=\"f_title\" id=\"txt_8287\" onclick=\"Sds(this.id);\" onblur=\"Sds2(this.id);\" style=\"font-size:12px;   font-family: \'Akshar\', sans-serif; color:#000;  margin:0px;  padding:0px;\">संवाददाता </div>\r\n </td>\r\n \r\n <td style=\"font-size:9px;\">|</td><td><div spellcheck=\"false\" class=\"f_title\" id=\"txt_1379\" onclick=\"Sds(this.id);\" onblur=\"Sds2(this.id);\" style=\"font-size:12px;  font-family: \'Akshar\', sans-serif;  color:#f04111;  margin:0px;  padding:0px;\">दतिया </div>\r\n </td>\r\n </tr></tbody></table> \r\n </div>\r\n \r\n \r\n <div style=\"   margin-top:4px; \" class=\"f_desc\"><div onclick=\"Sds(this.id);\" id=\"txt_421\" style=\"font-size: 8px; font-family: &quot;Playfair Display&quot;, serif; line-height: 1.6; font-weight: bolder; color: rgb(250, 200, 82);\">gfhhfhfhfhfhf</div> </div>\r\n\r\n\r\n\r\n</td>\r\n\r\n<td style=\"width:45%; padding-left:5px; vertical-align:top;\">\r\n  <div style=\"  padding:0px 0px;   margin-bottom:2px;\">\r\n  \r\n  \r\n   		 <div><img src=\"img2/img13.jpeg\" id=\"txt_9450\" onclick=\"Selecta(this.id)\" style=\"  max-height:280px; width:100%;\"></div>\r\n\r\n<div id=\"txt_650\" onclick=\"Sds(this.id);\" style=\" color:#000; border-bottom:1px solid grey; padding:2px; text-align:center;  font-size:7px; color:#000;    \" class=\"f_desc\">Jennifer Aniston &amp; Cast Took Home Only 16.6% Over The Years  </div>\r\n\r\n <div style=\"background-color:#ebebe8; padding:2px; \">\r\n <div style=\"  color:#000; line-height:1; padding:2px;  font-size:10px;  \" onclick=\"Sds(this.id);\" class=\"f_title\" id=\"txt_7319\">Tories rebel over Sunak\'s new immigration targets</div>\r\n<div style=\" padding:2px;    font-size:8px;   text-align: justify; \" onclick=\"Sds(this.id);\" id=\"txt_4393\" class=\"f_desc\">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scram  bled it to make a type specimen book. It has survived not only five c  type and scram  bled it to make a type specimen book. </div>\r\n</div>\r\n </div>\r\n</td>\r\n\r\n\r\n\r\n</tr>\r\n</tbody></table>\r\n \r\n\r\n\r\n\r\n</div>\r\n \r\n\r\n\r\n \r\n\r\n  </div>\r\n   </div>\r\n	 \r\n	   </div>\r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n\r\n</div></td></tr><tr class=\"area_hover\" onclick=\"Hover(this.id)\" id=\"a_a_784454543\"><td><div id=\"col_style_784454543\">\r\n\r\n\r\n<style> \r\n.desc_col_2 {\r\n	\r\n  column-count: 2;\r\n  width:100%;\r\n      text-align: justify;\r\n column-gap: 4px;\r\n}\r\n\r\n\r\n\r\n</style>\r\n\r\n\r\n\r\n\r\n \r\n   \r\n   	 <div style=\" color:#000;    width:100%; margin:0px; padding:0px;  \">\r\n		 \r\n	   <div style=\" margin:0px;  padding:0px;  padding-top:5px; \">\r\n	    <div style=\" color:#000;     width:100%; margin:0px; padding:0px;  \">\r\n		  <div class=\" \" style=\" margin:0px;  padding:0px;  \">\r\n		      		\r\n\r\n <div style=\"  color:#000;   padding:5px 10px; line-height:1.2;  text-align:center; font-size:18px;  \" onclick=\"Sds(this.id);\" class=\"f_title\" id=\"txt_1571\">Jennifer Aniston &amp; Cast Took Home Only 16.6% Over The Years  </div>\r\n\r\n  <div style=\"padding-bottom:10px;\">\r\n <center> \r\n<div style=\"background-color:#969675; padding:2px 5px;\">\r\n\r\n <span id=\"ds_1494\" onclick=\"Sds(this.id);\" style=\"  margin-bottom:5px;      line-height:1.1; font-weight:bold; color:#e2e627;  text-align:center;  font-size:10px;  \" class=\"f_title\">टेनिस प्लेयर मर्डर-  </span>\r\n<span id=\"ds_2733\" onclick=\"Sds(this.id);\" style=\"  margin-bottom:5px;      line-height:1.1; font-weight:bold; color:#000;  text-align:center;  font-size:10px;  \" class=\"f_title\">राधिका की नहीं थी एकेडमी:बाप ने पहले कहा था</span>\r\n</div>\r\n \r\n</center>\r\n</div>\r\n<table style=\"width:100%;\">\r\n<tbody><tr>\r\n\r\n<td style=\"padding-right:5px; vertical-align:top; border-right:1px solid #000; \">\r\n 	 \r\n	 \r\n	\r\n\r\n\r\n\r\n	 <div style=\"border-bottom:1px solid #666; \">\r\n	 <table style=\"  padding:0px; margin:0px;  margin-bottom:3px; \"><tbody><tr>\r\n		<td><div spellcheck=\"false\" class=\"f_title\" id=\"txt_8287\" onclick=\"Sds(this.id);\" onblur=\"Sds2(this.id);\" style=\"font-size:12px;   font-family: \'Akshar\', sans-serif; color:#000;  margin:0px;  padding:0px;\">संवाददाता </div>\r\n </td>\r\n \r\n <td style=\"font-size:9px;\">|</td><td><div spellcheck=\"false\" class=\"f_title\" id=\"txt_1379\" onclick=\"Sds(this.id);\" onblur=\"Sds2(this.id);\" style=\"font-size:12px;  font-family: \'Akshar\', sans-serif;  color:#f04111;  margin:0px;  padding:0px;\">दतिया </div>\r\n </td>\r\n </tr></tbody></table> \r\n </div>\r\n \r\n \r\n <div style=\"   margin-top:4px; \" class=\"f_desc\"><div onclick=\"Sds(this.id);\" id=\"txt_421\" style=\"font-size:8px;  font-family: \'Playfair Display\', serif;\">   Lorem Ipsum is simply dummy text of the printing and It was   It was popularised in the 1960s with the release of Letraset sheets containing.  typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scram  bled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing. It was popularised in the 1960s with the release of Letraset sheets containing  It was popularised in the 1960s with the release of Letraset sheets containing. It was popularised in the 1960s with the release of Letraset sheets containing.It was popularised  popularised popularised in th It was popularised in the 1960s with the release of Letraset sheets containinIt was popularised in the 1960s with the release of Letraset sheets containing.</div> </div>\r\n\r\n\r\n\r\n</td>\r\n\r\n<td style=\"width:45%; padding-left:5px; vertical-align:top;\">\r\n  <div style=\"  padding:0px 0px;   margin-bottom:2px;\">\r\n  \r\n  \r\n   		 <div><img src=\"img2/img13.jpeg\" id=\"txt_9450\" onclick=\"Selecta(this.id)\" style=\"  max-height:280px; width:100%;\"></div>\r\n\r\n<div id=\"txt_650\" onclick=\"Sds(this.id);\" style=\" color:#000; border-bottom:1px solid grey; padding:2px; text-align:center;  font-size:7px; color:#000;    \" class=\"f_desc\">Jennifer Aniston &amp; Cast Took Home Only 16.6% Over The Years  </div>\r\n\r\n <div style=\"background-color:#ebebe8; padding:2px; \">\r\n <div style=\"  color:#000; line-height:1; padding:2px;  font-size:10px;  \" onclick=\"Sds(this.id);\" class=\"f_title\" id=\"txt_7319\">Tories rebel over Sunak\'s new immigration targets</div>\r\n<div style=\" padding:2px;    font-size:8px;   text-align: justify; \" onclick=\"Sds(this.id);\" id=\"txt_4393\" class=\"f_desc\">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scram  bled it to make a type specimen book. It has survived not only five c  type and scram  bled it to make a type specimen book. </div>\r\n</div>\r\n </div>\r\n</td>\r\n\r\n\r\n\r\n</tr>\r\n</tbody></table>\r\n \r\n\r\n\r\n\r\n</div>\r\n \r\n\r\n\r\n \r\n\r\n  </div>\r\n   </div>\r\n	 \r\n	   </div>\r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n	   \r\n\r\n</div></td></tr></tbody></table>\r\n                </div>\r\n            </div>\r\n        </div></td></tr><tr id=\"tab_ds-8065\"><td><div class=\"row\" style=\"width:100%; margin:0; padding:0;\">\r\n            <div onclick=\"Open_layout(this.className)\" class=\"col-12 h_ds-8065_3\" id=\"col_12_12_ds-8065_3_2\" style=\"margin:0; padding:1px;\">\r\n                <div id=\"hcol_ds-8065_3\" class=\"area_hover\">\r\n                    <table style=\"width:100%;\" id=\"col_12_ds-8065_3\"></table>\r\n                </div>\r\n            </div>\r\n        </div></td></tr></tbody>\r\n   </table>\r\n </div>\r\n </div>\r\n   \r\n<div id=\"footer_style\" class=\"sd\" style=\" background-color:#fff; position:absolute; width:100%; bottom:0px; left:0px; width:100%;\">\r\n<div style=\"width:100%; background-color:#f7e3b2; font-size:10px;  text-align:left;\">\r\n<i class=\"fa fa-circle\" style=\"color:#3f86cc;\" aria-hidden=\"true\"></i>\r\n<i class=\"fa fa-circle\" style=\"color:#db2ea7;\" aria-hidden=\"true\"></i>\r\n<i class=\"fa fa-circle\" style=\"color:#e6cd2e;\" aria-hidden=\"true\"></i>\r\n<i class=\"fa fa-circle\" style=\"color:#000000;\" aria-hidden=\"true\"></i>\r\n</div>\r\n\r\n</div>\r\n</div> </div>\r\n\r\n<div id=\"fon\">\r\n<style> .fonts_94218 .f_title {font-family: \'Baloo 2\', cursive;}</style>\r\n</div>\r\n<div id=\"fon2\">\r\n<style>.fonts_94218  .f_desc { font-family: \'Noto Sans Devanagari\', sans-serif; }</style>\r\n</div>\r\n<input type=\"text\" style=\"display:none;\" id=\"fonts_fix\" value=\"fonts_94218\">\r\n<input type=\"text\" style=\"display:none;\" id=\"f_title_t\" value=\"\">\r\n<input type=\"text\" style=\"display:none;\" id=\"f_desc_t\" value=\"\">', ' <table style=\"width:100%; margin-top:2px;\" id=\"tab_logic4\">\r\n        <tr id=\"tab4_ds-4484\">\r\n            <td>\r\n                <div style=\"padding:5px;\" id=\"fgds-4484\">\r\n\r\n\r\n\r\n\r\n\r\n<div id=\"add_rowr\" class=\"full_row\">\r\n\r\n\r\n\r\n\r\n<div>\r\n<table>\r\n<tbody><tr>\r\n<td><div class=\"row_txt\">Row: 2</div></td>\r\n\r\n<td style=\"\"> <div class=\"too_row sd td_col\" id=\"too_row_ds-4484_1\" onclick=\"Layout_edit(\'sub_layout_ds-4484\'); Open_col(\'row1_ds-4484\' , this.id); Hover(\'hcol_ds-4484_1\');  b_News_set(\'col_3_ds-4484_1\'  , \'selected_set_ds-4484_1\' , \'b_3\'); \" style=\"width: 45px; background-color: rgb(224, 70, 206); color: rgb(255, 255, 255);\">3</div> </td>\r\n<td style=\"\"> <div class=\"too_row sd td_col\" id=\"too_row_ds-4484_2\" onclick=\"Layout_edit(\'sub_layout_ds-4484\'); Open_col(\'row2_ds-4484\' , this.id);  Hover(\'hcol_ds-4484_2\');  b_News_set(\'col_9_ds-4484_2\'  , \'selected_set_ds-4484_2\' , \'b_9\'); \" style=\"width: 135px; background-color: rgb(224, 70, 206); color: rgb(255, 255, 255);\">9</div> </td>\r\n\r\n\r\n\r\n<td> <div style=\" text-align:center; background-color:#fff; margin-left:40px;\"> <i onclick=\"M_Row_del(\'ds-4484\');\" style=\"color:red; padding:3px; font-size:30px; cursor:pointer;\" class=\"fa fa-trash\"></i> </div> </td>\r\n<td> <div style=\" text-align:center; margin-left:30px; \">   <i style=\"padding:3px; font-size:30px; color:#fff; font-weight:bold; cursor:pointer; \" onclick=\"Rowup(\'sub_layout_ds-4484\');\" class=\"fa fa-angle-up\"></i> </div> </td>\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n\r\n\r\n<div class=\"sub_l\" style=\"display: none;\" id=\"sub_layout_ds-4484\">\r\n<table style=\" width:100%;  \">\r\n\r\n<tbody><tr style=\"display: none;\" class=\"too\" id=\"row1_ds-4484\">\r\n<td style=\"width:100%;\">\r\n<div style=\"width:100%; \">\r\n<table style=\"width:100%;\">\r\n<tbody><tr style=\"border-bottom:0.5px solid #fff; \">\r\n\r\n<td style=\"  width:100%; padding:2px;   \">\r\n<div style=\"width:100%; overflow:auto;\">\r\n<table style=\" \" id=\"\">\r\n<tbody><tr id=\"selected_set_ds-4484_1\">\r\n<td><div id=\"df_677992427\" class=\"a_a_677992427\" onmouseover=\"changeDef(this.className)\" onmouseout=\"changeDef2(this.className)\" onclick=\"Hello(this.id , this.className)\" style=\"  margin-left:3px; margin-right:3px;  font-size:14px;  cursor:pointer; background-color:#fff; position:relative; \"><img class=\"ad_selected_set_ds-4484_1\" id=\"df_677992427,a_a_677992427\" src=\"img4/ad10.jpg\" style=\"height:70px;\"> <div style=\"position:absolute; left:0px;  bottom:0px; text-align:center; width:100%; \"><i style=\"color:red;\" class=\"fa fa-close\"></i></div></div></td><td><div id=\"df_607483087\" class=\"a_a_607483087\" onmouseover=\"changeDef(this.className)\" onmouseout=\"changeDef2(this.className)\" onclick=\"Hello(this.id , this.className)\" style=\"  margin-left:3px; margin-right:3px;  font-size:14px;  cursor:pointer; background-color:#fff; position:relative; \"><img class=\"ad_selected_set_ds-4484_1\" id=\"df_607483087,a_a_607483087\" src=\"img4/ad10.jpg\" style=\"height:70px;\"> <div style=\"position:absolute; left:0px;  bottom:0px; text-align:center; width:100%; \"><i style=\"color:red;\" class=\"fa fa-close\"></i></div></div></td></tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n<tr>\r\n\r\n\r\n<td style=\"width:100%;\">\r\n<div id=\"scroll_ds-4484_1\" style=\" padding:5px; width:100%;  overflow:auto;   \">\r\n<table></table>\r\n<table style=\"   \" id=\"\">\r\n\r\n<tbody><tr>\r\n\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_12_1.html\' , \'selected_set_ds-4484_1\' , \'advt.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/advt.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n\r\n \r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'rashifal_1.html\' , \'selected_set_ds-4484_1\' , \'rashifal_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/rashifal_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'missing1.html\' , \'selected_set_ds-4484_1\' , \'missing1.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/missing1.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad14.html\' , \'selected_set_ds-4484_1\' , \'ad14.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad14.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad13.html\' , \'selected_set_ds-4484_1\' , \'ad13.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad13.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad10.html\' , \'selected_set_ds-4484_1\' , \'ad10.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad10.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad9.html\' , \'selected_set_ds-4484_1\' , \'ad9.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad9.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad4.html\' , \'selected_set_ds-4484_1\' , \'ad4.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad4.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad3.html\' , \'selected_set_ds-4484_1\' , \'ad3.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad3.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad2.html\' , \'selected_set_ds-4484_1\' , \'ad2.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad2.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'ad1.html\' , \'selected_set_ds-4484_1\' , \'ad1.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/ad1.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_8.html\' , \'selected_set_ds-4484_1\' , \'col_3_8.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_8.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_7.html\' , \'selected_set_ds-4484_1\' , \'col_3_7.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_7.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_6.html\' , \'selected_set_ds-4484_1\' , \'col_3_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_5.html\' , \'selected_set_ds-4484_1\' , \'col_3_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_2_12.html\' , \'selected_set_ds-4484_1\' , \'col_2_12.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_2_12.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_2_11.html\' , \'selected_set_ds-4484_1\' , \'col_2_11.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_2_11.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_94.html\' , \'selected_set_ds-4484_1\' , \'col_94.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_94.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_93.html\' , \'selected_set_ds-4484_1\' , \'col_93.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_93.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_92.html\' , \'selected_set_ds-4484_1\' , \'col_92.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_92.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_4_9.html\' , \'selected_set_ds-4484_1\' , \'col_4_9.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_9.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_4_8.html\' , \'selected_set_ds-4484_1\' , \'col_4_8.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_8.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_4_6.html\' , \'selected_set_ds-4484_1\' , \'col_4_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_12.html\' , \'selected_set_ds-4484_1\' , \'col_12.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col2_11.html\' , \'selected_set_ds-4484_1\' , \'col2_11.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col2_11.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col2_10.html\' , \'selected_set_ds-4484_1\' , \'col2_10.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col2_10.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=6\' , \'selected_set_ds-4484_1\' , \'start_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=5\' , \'selected_set_ds-4484_1\' , \'start_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=4\' , \'selected_set_ds-4484_1\' , \'start_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=3\' , \'selected_set_ds-4484_1\' , \'start_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=2\' , \'selected_set_ds-4484_1\' , \'start_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'startq.html?s=1\' , \'selected_set_ds-4484_1\' , \'start_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_4.html\' , \'selected_set_ds-4484_1\' , \'col_3_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_3.html\' , \'selected_set_ds-4484_1\' , \'col_3_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_2.html\' , \'selected_set_ds-4484_1\' , \'col_3_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_3_1.html\' , \'selected_set_ds-4484_1\' , \'col_3_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_3_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_6_9.html\' , \'selected_set_ds-4484_1\' , \'col_6_9.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_9.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_6_8.html\' , \'selected_set_ds-4484_1\' , \'col_6_8.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_8.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_2_10.html\' , \'selected_set_ds-4484_1\' , \'col_2_10.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_2_10.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_2_9.html\' , \'selected_set_ds-4484_1\' , \'col_2_9.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_2_9.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_3_ds-4484_1\' , \'col_2_8.html\' , \'selected_set_ds-4484_1\' , \'col_2_8.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_2_8.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n\r\n\r\n<!--------------------------------------------------------------------------------------------------------------------->\r\n\r\n\r\n\r\n<tr style=\"display: none;\" class=\"too\" id=\"row2_ds-4484\">\r\n<td style=\"width:100%;\">\r\n<div style=\"width:100%; \">\r\n<table style=\"width:100%;\">\r\n<tbody><tr style=\"border-bottom:0.5px solid #fff; \">\r\n\r\n<td style=\" width:100%; padding:2px;   \">\r\n<div style=\"width:100%; overflow:auto;\">\r\n<table style=\" \" id=\"\">\r\n<tbody><tr id=\"selected_set_ds-4484_1\">\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n<tr>\r\n\r\n\r\n<td style=\"width:100%;\">\r\n<div id=\"scroll_ds-4484_1\" style=\" padding:5px; width:100%;  overflow:auto;  \">\r\n<table style=\"  \" id=\"\">\r\n<tbody><tr>\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_12_1.html\' , \'selected_set_ds-4484_2\' , \'advt.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/advt.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n \r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'cal_89_2.html\' , \'selected_set_ds-4484_2\' , \'cal_full_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/cal_full_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'cal_89_1.html\' , \'selected_set_ds-4484_2\' , \'cal_89_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/cal_89_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_98.html\' , \'selected_set_ds-4484_2\' , \'col_98.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_98.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_97.html\' , \'selected_set_ds-4484_2\' , \'col_97.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_97.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_96.html\' , \'selected_set_ds-4484_2\' , \'col_96.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_96.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_95.html\' , \'selected_set_ds-4484_2\' , \'col_95.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_95.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'rashifal_3.html\' , \'selected_set_ds-4484_2\' , \'rashifal_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/rashifal_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_91.html\' , \'selected_set_ds-4484_2\' , \'col_91.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_91.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_90.html\' , \'selected_set_ds-4484_2\' , \'col_90.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_90.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_11.html\' , \'selected_set_ds-4484_2\' , \'col_8_11.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_11.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_10.html\' , \'selected_set_ds-4484_2\' , \'col_8_10.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_10.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_89.html\' , \'selected_set_ds-4484_2\' , \'col_89.JPG\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_89.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_88.html\' , \'selected_set_ds-4484_2\' , \'col_88.JPG\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_88.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_85.html\' , \'selected_set_ds-4484_2\' , \'col_85.JPG\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_85.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_84.html\' , \'selected_set_ds-4484_2\' , \'col_84.JPG\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_84.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_83.html\' , \'selected_set_ds-4484_2\' , \'col_83.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_83.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_82.html\' , \'selected_set_ds-4484_2\' , \'col_82.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_82.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_81.html\' , \'selected_set_ds-4484_2\' , \'col_81.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_81.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_80.html\' , \'selected_set_ds-4484_2\' , \'col_80.jpg\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_80.JPG\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_4_7.html\' , \'selected_set_ds-4484_2\' , \'col_4_7.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_7.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_4_4.html\' , \'selected_set_ds-4484_2\' , \'col_4_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_4_3.html\' , \'selected_set_ds-4484_2\' , \'col_4_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_4_2.html\' , \'selected_set_ds-4484_2\' , \'col_4_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_4_1.html\' , \'selected_set_ds-4484_2\' , \'col_4_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_15.html\' , \'selected_set_ds-4484_2\' , \'col_15.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_15.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_14.html\' , \'selected_set_ds-4484_2\' , \'col_14.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_14.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=6\' , \'selected_set_ds-4484_2\' , \'start_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=5\' , \'selected_set_ds-4484_2\' , \'start_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=4\' , \'selected_set_ds-4484_2\' , \'start_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=3\' , \'selected_set_ds-4484_2\' , \'start_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=2\' , \'selected_set_ds-4484_2\' , \'start_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'startq.html?s=1\' , \'selected_set_ds-4484_2\' , \'start_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_15.html\' , \'selected_set_ds-4484_2\' , \'col_12_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_14.html\' , \'selected_set_ds-4484_2\' , \'col_12_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_13.html\' , \'selected_set_ds-4484_2\' , \'col_12_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_12.html\' , \'selected_set_ds-4484_2\' , \'col_12_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_11.html\' , \'selected_set_ds-4484_2\' , \'col_6_11.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_11.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_6_10.html\' , \'selected_set_ds-4484_2\' , \'col_6_10.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_10.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_4.html\' , \'selected_set_ds-4484_2\' , \'col_8_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_3.html\' , \'selected_set_ds-4484_2\' , \'col_8_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_2.html\' , \'selected_set_ds-4484_2\' , \'col_8_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_9_ds-4484_2\' , \'col_8_1.html\' , \'selected_set_ds-4484_2\' , \'col_8_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			</tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n\r\n\r\n<!----------------------------------------------------------------------------------------------------------------------------->\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</tbody></table>\r\n\r\n</div>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</div>\r\n\r\n\r\n\r\n</div>\r\n            </td>\r\n        </tr>\r\n    \r\n        <tr id=\"tab4_ds-8065\">\r\n            <td>\r\n                <div style=\"padding:5px;\" id=\"fgds-8065\">\r\n\r\n\r\n\r\n\r\n\r\n<div id=\"add_rowr\" class=\"full_row\">\r\n\r\n\r\n\r\n\r\n<div>\r\n<table style=\" \">\r\n<tbody><tr>\r\n<td><div class=\"row_txt\">Row: 1</div></td>\r\n\r\n\r\n<td style=\"\"> <div class=\"too_row td_col sd\" id=\"too_row_ds-8065_2\" onclick=\"Layout_edit(\'sub_layout_ds-7389\'); Open_col(\'row1_ds-7389\' , this.id); Hover(\'hcol_ds-8065_2\');  b_News_set(\'col_12_ds-8065_2\'  , \'selected_set_ds-8065_2\' , \'b_12\'); \" style=\"width: 180px; font-size: 20px; padding: 10px 0px; background-color: rgb(247, 191, 37); color: rgb(0, 0, 0);\">12</div> </td>\r\n\r\n\r\n\r\n\r\n<td> <div style=\" text-align:center; margin-left:40px; background-color:#fff;\"> <i onclick=\"M_Row_del(\'ds-7389\');\" style=\"cursor:pointer; padding:3px; font-size:30px; color:red;\" class=\"fa fa-trash\"></i> </div> </td>\r\n<td> <div style=\" text-align:center; margin-left:30px;\">   <i style=\"padding:3px; font-size:30px; color:#fff; font-weight:bold; cursor:pointer; \" onclick=\"Rowup(\'sub_layout_ds-7389\');\" class=\"fa fa-angle-up\"></i> </div> </td>\r\n\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n\r\n\r\n<div class=\"sub_2\" style=\"display: block;\" id=\"sub_layout_ds-7389\">\r\n<table style=\" width:100%;  \">\r\n\r\n\r\n<tbody><tr style=\"display: block;\" class=\"too\" id=\"row1_ds-7389\">\r\n<td style=\"width:100%;\">\r\n<div style=\"width:100%; \">\r\n<table style=\"width:100%;\">\r\n<tbody><tr style=\"border-bottom:0.5px solid #fff; \">\r\n\r\n\r\n<td style=\" width:100%; padding:2px;   \">\r\n<div style=\"width:100%; overflow:auto;\">\r\n<table style=\" \" id=\"\">\r\n<tbody><tr id=\"selected_set_ds-8065_2\">\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n<tr>\r\n\r\n<td style=\"width:100%;\">\r\n<div id=\"scroll_ds-8065_2\" style=\" padding:5px;   \">\r\n<table style=\"  overflow:hidden;  \" id=\"\">\r\n<tbody><tr>\r\n\r\n\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_1.html\' , \'selected_set_ds-8065_2\' , \'advt.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/advt.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n\r\n\r\n\r\n \r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'cal_full_1.html\' , \'selected_set_ds-8065_2\' , \'cal_full_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/cal_full_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_98.html\' , \'selected_set_ds-8065_2\' , \'col_98.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_98.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_97.html\' , \'selected_set_ds-8065_2\' , \'col_97.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_97.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_96.html\' , \'selected_set_ds-8065_2\' , \'col_96.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_96.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_95.html\' , \'selected_set_ds-8065_2\' , \'col_95.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_95.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'rashifal_4.html\' , \'selected_set_ds-8065_2\' , \'rashifal_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/rashifal_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_91.html\' , \'selected_set_ds-8065_2\' , \'col_91.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_91.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_90.html\' , \'selected_set_ds-8065_2\' , \'col_90.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_90.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_4_7.html\' , \'selected_set_ds-8065_2\' , \'col_4_7.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_7.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_4_4.html\' , \'selected_set_ds-8065_2\' , \'col_4_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_4_3.html\' , \'selected_set_ds-8065_2\' , \'col_4_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_4_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=6\' , \'selected_set_ds-8065_2\' , \'start_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=5\' , \'selected_set_ds-8065_2\' , \'start_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=4\' , \'selected_set_ds-8065_2\' , \'start_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=3\' , \'selected_set_ds-8065_2\' , \'start_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=2\' , \'selected_set_ds-8065_2\' , \'start_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'startq.html?s=1\' , \'selected_set_ds-8065_2\' , \'start_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/start_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_6.html\' , \'selected_set_ds-8065_2\' , \'col_12_6.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_6.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_5.html\' , \'selected_set_ds-8065_2\' , \'col_12_5.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_5.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_4.html\' , \'selected_set_ds-8065_2\' , \'col_12_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_3.html\' , \'selected_set_ds-8065_2\' , \'col_12_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_6_11.html\' , \'selected_set_ds-8065_2\' , \'col_6_11.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_11.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_6_10.html\' , \'selected_set_ds-8065_2\' , \'col_6_10.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_6_10.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_2.html\' , \'selected_set_ds-8065_2\' , \'col_12_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_8_4.html\' , \'selected_set_ds-8065_2\' , \'col_8_4.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_4.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_8_3.html\' , \'selected_set_ds-8065_2\' , \'col_8_3.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_3.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_8_2.html\' , \'selected_set_ds-8065_2\' , \'col_8_2.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_2.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_8_1.html\' , \'selected_set_ds-8065_2\' , \'col_8_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_8_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n<td style=\"white-space: nowrap; \">\r\n<div class=\"\" style=\" cursor:pointer; margin-left:3px; margin-right:3px;  background-color:#fff;  \" onclick=\"News_set(\'col_12_ds-8065_2\' , \'col_12_1.html\' , \'selected_set_ds-8065_2\' , \'col_12_1.png\' );\">\r\n<img src=\"http://localhost/epaper/uploads/icon/col_12_1.png\" class=\"zoomimg\" style=\" height:70px;\">\r\n</div>\r\n</td>\r\n			\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</tr>\r\n</tbody></table>\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n</tbody></table>\r\n\r\n</div>\r\n</td>\r\n</tr>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</tbody></table>\r\n\r\n</div>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</div>\r\n\r\n\r\n</div>\r\n            </td>\r\n        </tr>\r\n    </table>', 'ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo', NULL, NULL, '2026-01-19 18:47:17', '2026-01-19 18:47:52', 'draft');

-- --------------------------------------------------------

--
-- Table structure for table `epapers`
--

CREATE TABLE `epapers` (
  `epaper_id` varchar(50) NOT NULL,
  `epaper_name` varchar(255) DEFAULT NULL,
  `template_code` text DEFAULT NULL,
  `adapter_code` text DEFAULT NULL,
  `template_id` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `epaper_layouts`
--

CREATE TABLE `epaper_layouts` (
  `id` int(11) NOT NULL,
  `page_number` int(11) NOT NULL,
  `zone_id` varchar(50) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` enum('news','image','advertisement') DEFAULT 'news',
  `position` int(11) DEFAULT 0,
  `styles` text DEFAULT NULL COMMENT 'JSON styles',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `reporter_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `reporter` varchar(255) DEFAULT NULL,
  `page_number` int(11) DEFAULT 1,
  `field_id` int(11) DEFAULT 0,
  `status` enum('pending','approved') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_by` varchar(50) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` datetime DEFAULT NULL,
  `published_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `reporter_id`, `title`, `content`, `image`, `category`, `state`, `city`, `reporter`, `page_number`, `field_id`, `status`, `created_at`, `approved_by`, `approved_at`, `reviewed_at`, `created_by`, `updated_at`, `updated_by`, `published_at`) VALUES
(1, 1, 'दहेज हत्या मामले में महिला अभियुक्त को 7 वर्ष की सश्रम कारावास की सजा, 10 हजार रुपये जुर्माना', 'छपरा जिले के मशरक थाना क्षेत्र में दर्ज दहेज हत्या के एक मामले में छपरा व्यवहार न्यायालय ने एक महिला अभियुक्त को दोषी करार देते हुए 7 वर्ष की सश्रम कारावास की सजा सुनाई है। साथ ही अदालत ने 10 हजार रुपए अर्थदंड भी लगाया है। अर्थदंड अदा नहीं करने पर 6 माह की अतिरिक्त सश्रम कारावास की सजा भुगतनी होगी।', '', NULL, NULL, NULL, NULL, 1, 0, 'pending', '2026-01-07 05:23:06', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 1, 'अंकिता हत्याकांड', 'अंकिता भंडारी हत्याकांड में शुरू से ही वीआईपी के नाम को लेकर लोग सीबीआई जांच की मांग कर रहे थे। वहीं, बीते दिनों वायरल ऑडियो वीडियो प्रकरण के बाद यह मांग और तेज हो गई थी। अब सीएम ने इस मामले में सीबीआई जांच की संस्तुति कर दी है।', NULL, NULL, NULL, NULL, NULL, 1, 0, 'pending', '2026-01-07 05:23:06', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 2, 'देश में नई शिक्षा नीति लागू', 'केंद्र सरकार ने नई शिक्षा नीति को लागू करने का निर्णय लिया है। इस नीति के तहत विद्यार्थियों को व्यावहारिक ज्ञान पर अधिक ध्यान दिया जाएगा। शिक्षा मंत्री ने कहा कि यह नीति भारत को ज्ञान का केंद्र बनाने में मदद करेगी। विशेषज्ञों का मानना है कि इससे रोजगार के नए अवसर पैदा होंगे।', NULL, NULL, NULL, NULL, NULL, 1, 0, 'pending', '2026-01-09 12:33:51', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 1, 'भोजपुरी सिंगर रितेश पांडेय ने छोड़ा प्रशांत किशोर का साथ, सोशल मीडिया पर लिखा भावुक पोस्ट', 'प्रशांत किशोर की पार्टी जनसुराज को बड़ा झटका लगा है. बिहार चुनाव में पार्टी के लिए मैदान में उतरे भोजपुरी गायक और नेता रितेश पांडेय ने पार्टी से इस्तीफा दे दिया है. उन्होंने सोशल मीडिया प्लेटफॉर्म X पर पोस्ट कर इसकी जानकारी दी.रितेश पांडेय ने लिखा कि एक जिम्मेदार भारतीय होने के नाते उन्होंने जनसुराज से जुड़कर लोकतंत्र के महापर्व में हिस्सा लिया. चुनाव के नतीजे उनके पक्ष में नहीं रहे. इसके बावजूद उन्हें कोई अफसोस नहीं है. उन्होंने कहा कि मैंने अपना काम पूरी ईमानदारी से किया', 'riteshpandey.jpg', NULL, 'bihar', 'patna', NULL, 1, 0, 'pending', '2026-01-12 10:26:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 1, ' कांग्रेस के दही-चूड़ा भोज में घटक दलों को न्योता नहीं, पार्टी के MLA भी नदारद, राजेश राम ने क्या कहा?', 'कांग्रेस की तरफ से आज दही-चूड़ा भोज का आयोजन किया गया. लेकिन इस भोज में महागठबंधन के घटक दलों को न्योता नहीं दिया गया. इसके साथ ही कांग्रेस के विधायक भी नदारद रहे. ऐसे में यह बिहार की सियासत में बड़े उलटफेर का संकेत माना जा रहा है.\r\n', 'dahichura.jpg', NULL, 'bihar', 'patna', NULL, 1, 0, 'pending', '2026-01-12 10:26:36', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 2, 'शेरपुर-कन्हौली के बीच खत्म हुआ 2 साल का इंतजार, अब दौड़ेगी गाड़ियां, जानें जमीन अधिग्रहण का नया प्लान', 'पटना रिंग रोड परियोजना का सबसे बड़ा रोड़ा अब हटने वाला है. शेरपुर से कन्हौली के बीच 177.65 एकड़ जमीन के अधिग्रहण को लेकर दो साल से चला आ रहा संकट समाप्त हो गया है.पथ निर्माण विभाग के प्रस्ताव पर वित्त विभाग ने जमीन अधिग्रहण के लिए 50 प्रतिशत राशि देने की सहमति दे दी है. अब कैबिनेट की मंजूरी के बाद किसानों को मुआवजा देकर अधिग्रहण की प्रक्रिया पूरी की जाएगी. इस पर कुल 290 करोड़ रुपये खर्च होंगे, जिसे केंद्र और राज्य सरकार मिलकर आधा-आधा वहन करेंगी.', 'ringroad.jpg', NULL, 'bihar', 'patna', NULL, 1, 0, 'pending', '2026-01-12 10:30:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 2, 'आरसीपी सिंह खरमास बाद सीएम नीतीश की पार्टी JDU करेंगे ज्वाइन? जनसुराज नेता ने मुस्कुरा कर दिया बड़ा इशारा', 'बिहार की सियासत में जनसुराज नेता आरसीपी सिंह के बड़े बयान के बाद हलचल तेज हो गई है. कयास लगाए जा रहे हैं कि वे खरमास के बाद सीएम नीतीश कुमार की पार्टी जेडीयू ज्वाइन कर सकते हैं. आज मीडियाकर्मियों की तरफ से सवाल किया गया कि पटेल परिवार का कहना है कि नीतीश और आरसीपी सिंह एक हो सकते हैं. इस पर आरसीपी सिंह ने कहा, हम दोनों तो एक ही हैं. हम उनके साथ 25 सालों तक रहे हैं. जितना हम उन्हें जानते हैं और वे मुझे जानते हैं, उतना कोई नहीं जानता.भारतीय जनता पार्टी नीतीश कुमार को मुख्यमंत्री का चेहरा नहीं घोषित करेगी। 2. बिहार चुनाव में जीत के बाद भी भाजपा नीतीश कुमार को सीएम नहीं बनाएगी। 3. नीतीश कुमार बीमार हैं, बिहार के मतदाता उन्हें सीएम नहीं बनाएंगे।- यह तीन बातें पिछले साल, यानी 2025 में विपक्ष ने खूब प्रचारित की थी। यह सब बेकार चला गया तो 2026 की मियाद के साथ यह प्रचारित किया जा रहा है कि वह रिटायर हो जाएंगे। लेकिन, नीतीश कुमार तो अलग मूड में हैं। ', 'rcpsingh.jpg', NULL, 'bihar', 'patna', NULL, 1, 0, 'pending', '2026-01-12 10:30:50', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `news_assignment`
--

CREATE TABLE `news_assignment` (
  `id` int(11) NOT NULL,
  `news_id` int(11) DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `page_no` int(11) DEFAULT NULL,
  `section_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news_images`
--

CREATE TABLE `news_images` (
  `id` int(11) NOT NULL,
  `news_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `page_placements`
--

CREATE TABLE `page_placements` (
  `id` int(11) NOT NULL,
  `news_id` int(11) DEFAULT NULL,
  `publish_date` date DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `page_no` int(11) DEFAULT NULL,
  `section_no` int(11) DEFAULT NULL,
  `html_content` longtext DEFAULT NULL,
  `Created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `page_placements`
--

INSERT INTO `page_placements` (`id`, `news_id`, `publish_date`, `state`, `city`, `page_no`, `section_no`, `html_content`, `Created_at`) VALUES
(1, 1, '2026-01-02', '', '', 1, NULL, '<p>xdfcfgnbnm,nm.</p>', '2026-01-02 13:12:59');

-- --------------------------------------------------------

--
-- Table structure for table `page_sections`
--

CREATE TABLE `page_sections` (
  `id` int(11) NOT NULL,
  `page_no` int(11) DEFAULT NULL,
  `section_no` int(11) DEFAULT NULL,
  `type` enum('big','medium','small','photo','ad') DEFAULT NULL,
  `x` int(11) DEFAULT NULL,
  `y` int(11) DEFAULT NULL,
  `width` int(11) DEFAULT NULL,
  `height` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pending_approvals`
--

CREATE TABLE `pending_approvals` (
  `id` int(11) NOT NULL,
  `news_id` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reporters`
--

CREATE TABLE `reporters` (
  `id` int(11) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reporters`
--

INSERT INTO `reporters` (`id`, `mobile`, `state`, `city`, `status`, `created_at`, `updated_at`, `email`, `name`) VALUES
(1, '8979046830', 'Haryana', 'Gurgaon', 1, '2026-01-07 05:08:04', '2026-01-07 09:41:44', 'kritikau441@gmail.com', 'kritikauniyal'),
(2, '7656545789', 'Bihar', 'Patna', 1, '2026-01-07 05:20:59', '2026-01-07 09:50:59', 'chhotu@gmail.com', 'Chhotu sharma');

-- --------------------------------------------------------

--
-- Table structure for table `reporter_news`
--

CREATE TABLE `reporter_news` (
  `id` int(11) NOT NULL,
  `reporter_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `news_date` date NOT NULL,
  `status` enum('draft','submitted','approved','rejected') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `aadhaar` varchar(20) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','reporter') DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `aadhaar`, `state`, `city`, `designation`, `address`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@admin.com', NULL, NULL, NULL, NULL, NULL, NULL, '0192023a7bbd73250516f069df18b500', 'admin', 1, '2025-12-24 13:54:38'),
(2, 'Kritika', 'kritika@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, 'e10adc3949ba59abbe56e057f20f883e', 'reporter', 1, '2025-12-29 11:57:48');

-- --------------------------------------------------------

--
-- Table structure for table `user_plan`
--

CREATE TABLE `user_plan` (
  `id` int(11) NOT NULL,
  `user_id` varchar(100) NOT NULL,
  `plan_name` varchar(50) DEFAULT 'basic',
  `status` enum('active','expired') DEFAULT 'active',
  `expiry_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_plan`
--

INSERT INTO `user_plan` (`id`, `user_id`, `plan_name`, `status`, `expiry_date`, `created_at`) VALUES
(1, 'ovtc1Ms3UuznwFznYiwvM2PoMhKUHX33k8sLkNfHFNQOxeskBo', 'free', 'active', NULL, '2026-01-19 20:15:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `download_logs`
--
ALTER TABLE `download_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `editor_drafts`
--
ALTER TABLE `editor_drafts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `epapers`
--
ALTER TABLE `epapers`
  ADD PRIMARY KEY (`epaper_id`);

--
-- Indexes for table `epaper_layouts`
--
ALTER TABLE `epaper_layouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_zone_idx` (`page_number`,`zone_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_assignment`
--
ALTER TABLE `news_assignment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_images`
--
ALTER TABLE `news_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_id` (`news_id`);

--
-- Indexes for table `page_placements`
--
ALTER TABLE `page_placements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pending_approvals`
--
ALTER TABLE `pending_approvals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reporters`
--
ALTER TABLE `reporters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reporter_news`
--
ALTER TABLE `reporter_news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reporter_id` (`reporter_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_plan`
--
ALTER TABLE `user_plan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `download_logs`
--
ALTER TABLE `download_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `editor_drafts`
--
ALTER TABLE `editor_drafts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `epaper_layouts`
--
ALTER TABLE `epaper_layouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `news_assignment`
--
ALTER TABLE `news_assignment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news_images`
--
ALTER TABLE `news_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `page_placements`
--
ALTER TABLE `page_placements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pending_approvals`
--
ALTER TABLE `pending_approvals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reporters`
--
ALTER TABLE `reporters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reporter_news`
--
ALTER TABLE `reporter_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_plan`
--
ALTER TABLE `user_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `news_images`
--
ALTER TABLE `news_images`
  ADD CONSTRAINT `news_images_ibfk_1` FOREIGN KEY (`news_id`) REFERENCES `reporter_news` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reporter_news`
--
ALTER TABLE `reporter_news`
  ADD CONSTRAINT `reporter_news_ibfk_1` FOREIGN KEY (`reporter_id`) REFERENCES `reporters` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
