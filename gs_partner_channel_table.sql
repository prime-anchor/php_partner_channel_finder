-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- ホスト: localhost
-- 生成日時: 2026 年 12 月 22 日 11:43
-- サーバのバージョン： 10.11.19-MariaDB
-- PHP のバージョン: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `gs_db_class`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `gs_partner_channel_table`
--

CREATE TABLE `gs_partner_channel_table` (
  `id` int(11) NOT NULL,
  `target` varchar(64) NOT NULL,
  `contract_value` varchar(64) NOT NULL,
  `buying_process` varchar(128) NOT NULL,
  `sales_process` varchar(128) NOT NULL,
  `business_stage` varchar(128) NOT NULL,
  `result_type` varchar(128) NOT NULL,
  `scores` text NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `gs_partner_channel_table`
--

INSERT INTO `gs_partner_channel_table` (`id`, `target`, `contract_value`, `buying_process`, `sales_process`, `business_stage`, `result_type`, `scores`, `date`) VALUES
(1, '大企業', '50〜300万円', '個別提案', '個別提案', '販売方法確立', '未判定', '未計算', '2026-12-22 19:17:14'),
(2, '大企業', '50〜300万円', '個別提案', '個別提案', '販売方法確立', '戦略的販売代理店型', '{\"戦略的販売代理店型\":10,\"専門家・紹介パートナー型\":7,\"共同提案・アライアンス型\":6,\"分散型販売代理店モデル\":0,\"顧客リファラル型\":0}', '2026-12-22 19:21:33'),
(3, '大企業', '300万円以上', '個別提案', '個別提案', '販路拡大', '戦略的販売代理店型', '{\"戦略的販売代理店型\":11,\"共同提案・アライアンス型\":7,\"専門家・紹介パートナー型\":5,\"分散型販売代理店モデル\":0,\"顧客リファラル型\":0}', '2026-12-22 19:36:57'),
(4, '大企業', '300万円以上', '個別提案', '個別提案', '販路拡大', '戦略的販売代理店型', '{\"戦略的販売代理店型\":11,\"共同提案・アライアンス型\":7,\"専門家・紹介パートナー型\":5,\"分散型販売代理店モデル\":0,\"顧客リファラル型\":0}', '2026-12-22 19:38:16'),
(5, '大企業', '300万円以上', '個別提案', '個別提案', '販路拡大', '戦略的販売代理店型', '{\"戦略的販売代理店型\":11,\"共同提案・アライアンス型\":7,\"専門家・紹介パートナー型\":5,\"分散型販売代理店モデル\":0,\"顧客リファラル型\":0}', '2026-12-22 19:39:02'),
(6, '中小企業', '10万円未満', '第三者の推奨', '商品説明', '販路拡大', '顧客リファラル型', '{\"顧客リファラル型\":11,\"専門家・紹介パートナー型\":7,\"分散型販売代理店モデル\":6,\"戦略的販売代理店型\":0,\"共同提案・アライアンス型\":0}', '2026-12-22 19:40:26');

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `gs_partner_channel_table`
--
ALTER TABLE `gs_partner_channel_table`
  ADD PRIMARY KEY (`id`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `gs_partner_channel_table`
--
ALTER TABLE `gs_partner_channel_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
