-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 05, 2025 at 06:48 AM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u300701702_klfs`
--

-- --------------------------------------------------------

--
-- Table structure for table `footer`
--

CREATE TABLE `footer` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `Is_Active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer`
--

INSERT INTO `footer` (`id`, `content`, `Is_Active`, `created_at`) VALUES
(1, '<p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Attention Investors &amp; Disclaimer</span></b><span lang=\"EN-IN\"><br>\r\n<br>\r\nMindRaga Private Limited: SEBI Registration No. INZ000171733\r\n(Member of NSE &amp; BSE) | SEBI Registration No. IN-DP-526-2020 (CDSL) | NSE\r\nTM Code: 90149 | BSE TM Code:&nbsp;6678 | CIN: U51909MH2017PTC294360 | Compliance\r\nOfficer:&nbsp;Mrs. Vidhi Gandhi. Phone No: +917977753677. Email ID: <a href=\"mailto:compliance@kalpalabdhi.com\" target=\"_blank\"><span style=\"font-family: Arial, &quot;sans-serif&quot;;\">compliance@kalpalabdhi.com</span></a>\r\n| Registered Address:&nbsp;Shop 1A, Harekrishna Nagar Building, Jawahar Road, Ghatkopar\r\nEast, Mumbai, Maharashtra – 400077. | For any complaints email at <a href=\"mailto:grievance@kalpalabdhi.com\">grievance@kalpalabdhi.com</a></span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Procedure to file a complaint on <a href=\"https://scores.sebi.gov.in/\">SEBI SCORES</a>: Register on the SCORES\r\nportal. Mandatory details for filing complaints on SCORES include: Name, PAN,\r\nAddress, Mobile Number, and E-mail ID. Benefits include effective communication\r\nand speedy redressal of grievances. Please ensure you carefully read the <a href=\"https://www.sebi.gov.in/sebi_data/commondocs/ann5risk_p.pdf\">Risk Disclosure Document as prescribed by SEBI</a>,\r\nalong with our<span style=\"color:#0a57c9\">&nbsp;</span></span><a href=\"https://kalpalabdhi.com/assets/TERMSANDCONDITIONS.pdf\" target=\"_blank\" style=\"color:#0a57c9\">Terms of Use</a>\r\nand <a href=\"https://kalpalabdhi.com/assets/PrivacyPolicy.pdf\" target=\"_blank\" style=\"color:#0a57c9\">Privacy\r\nPolicy</a>.</p><p class=\"MsoNoSpacing\"><o:p></o:p></p><p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Disclaimer:</span></b><span lang=\"EN-IN\"> Investment in securities market are subject to market risks, read\r\nall the related documents carefully before investing.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">\r\n<i>Brokerage will not exceed the SEBI prescribed limit.</i></span></p><p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Risk disclosures on derivatives:<o:p></o:p></span></b></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl1 level1 lfo1\"><!--[if !supportLists]--><span lang=\"EN-IN\" style=\"font-family:Symbol;\r\nmso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol\">·<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span lang=\"EN-IN\">09 out of 10 individual traders\r\nin equity Futures and Options Segment, incurred net losses.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl1 level1 lfo1\"><!--[if !supportLists]--><span lang=\"EN-IN\" style=\"font-family:Symbol;\r\nmso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol\">·<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span lang=\"EN-IN\">On an average, loss makers registered\r\nnet trading loss close to ₹ 50,000.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl1 level1 lfo1\"><!--[if !supportLists]--><span lang=\"EN-IN\" style=\"font-family:Symbol;\r\nmso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol\">·<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span lang=\"EN-IN\">Over and above the net trading\r\nlosses incurred, loss makers expended an additional 28% of net trading losses as\r\ntransaction costs.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl1 level1 lfo1\"><!--[if !supportLists]--><span lang=\"EN-IN\" style=\"font-family:Symbol;\r\nmso-fareast-font-family:Symbol;mso-bidi-font-family:Symbol\">·<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span lang=\"EN-IN\">Those making net trading\r\nprofits, incurred between 15% to 50% of such profits as transaction cost.</span></p><p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Mutual Funds:</span></b><span lang=\"EN-IN\"> Top rated funds do not constitute any advice. Please read the offer\r\ndocuments carefully before investing. Kalpalabdhi shall not accept any\r\nliability arising out of your investments.<br>\r\nThese are not Exchange traded products, and the Member is just acting as\r\ndistributor. All disputes with respect to the distribution activity, would not\r\nhave access to Exchange investor redressal forum or Arbitration mechanism.</span></p><p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Attention Investors:</span></b><span lang=\"EN-IN\"> As per NSE circular dated July 6, 2022, BSE circular dated July 6,\r\n2022, investors are cautioned to abstain them from dealing in any schemes of\r\nunauthorised collective investments/portfolio management, indicative/\r\nguaranteed/fixed returns / payments etc. Investors are further cautioned to\r\navoid practices like:<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl0 level1 lfo2\"><!--[if !supportLists]--><span lang=\"EN-IN\">a)<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><!--[endif]--><span lang=\"EN-IN\">Sharing i) trading credentials – login id &amp; passwords including\r\nOTP’s., ii) trading strategies, iii) position details.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl0 level1 lfo2\"><!--[if !supportLists]--><span lang=\"EN-IN\">b)<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><!--[endif]--><span lang=\"EN-IN\">Trading in leveraged products /derivatives like Options without\r\nproper understanding, which could lead to losses.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl0 level1 lfo2\"><!--[if !supportLists]--><span lang=\"EN-IN\">c)<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><!--[endif]--><span lang=\"EN-IN\">Writing/ selling options or trading in option strategies based on\r\ntips, without basic knowledge &amp; understanding of the product and its risks<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl0 level1 lfo2\"><!--[if !supportLists]--><span lang=\"EN-IN\">d)<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><!--[endif]--><span lang=\"EN-IN\">Dealing in unsolicited tips through like Whatsapp, Telegram,\r\nInstagram, YouTube, Facebook, SMS, calls, etc.<o:p></o:p></span></p><p class=\"MsoNoSpacing\" style=\"margin-left:.25in;text-indent:-.25in;mso-list:\r\nl0 level1 lfo2\"><!--[if !supportLists]--><span lang=\"EN-IN\">e)<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></span><!--[endif]--><span lang=\"EN-IN\">Trading / Trading in “Options” based on recommendations from\r\nunauthorised / unregistered investment advisors and influencers.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Kindly, read the Advisory Guidelines for\r\nInvestors as prescribed by the Exchange with reference to their circular dated\r\n27th August, 2021 regarding investor awareness and safeguarding client’s assets\r\n:&nbsp;<a href=\"https://bit.ly/3jwnuwA\" target=\"_blank\">Advisory Guidelines For\r\nInvestors</a>.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Kindly, read the advisory as prescribed\r\nby the Exchange with reference to their circular dated January 14, 2022 regarding\r\nUpdation of mandatory KYC fields by March 31, 2022:&nbsp;<a href=\"https://uptx.to/KYC-Updation\" target=\"_blank\">KYC Updation</a><o:p></o:p></span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">&nbsp;</span></p><p class=\"MsoNoSpacing\"><b><span lang=\"EN-IN\">Investor Alert:</span></b><span lang=\"EN-IN\"><o:p></o:p></span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Prevent unauthorised transactions in\r\nyour Demat account by updating your mobile number with your depository participant.\r\nReceive alerts on your registered mobile number for debit and other important\r\ntransactions in your Demat account directly from CDSL on the same day. Prevent\r\nunauthorised transactions in your Trading account by updating your mobile\r\nnumbers/email addresses with your stock brokers. Receive information on your\r\ntransactions directly from the Exchange on your mobile/email at the end of the\r\nday. Issued in the interest of investors.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">KYC is a one-time exercise while dealing\r\nin securities markets - once KYC is done through a SEBI-registered intermediary\r\n(broker, DP, Mutual Fund, etc.), you need not undergo the same process again\r\nwhen you approach another intermediary. As a business, we don’t give stock tips\r\nand have not authorised anyone to trade on behalf of others. If you find anyone\r\nclaiming to be part of Kalpalabdhi and offering such services, please send us\r\nan email at&nbsp;<a href=\"mailto:grievance@kalpalabdhi.com\">grievance@kalpalabdhi.com</a>.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">No need to issue cheques by investors\r\nwhile subscribing to IPO. Just write the bank account number and sign in the\r\napplication form to authorise your bank to make payment in case of allotment.\r\nNo worries for refund as the money remains in investor’s account.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Stock Brokers can accept securities as\r\nmargin from clients only by way of pledge in the depository system w.e.f.\r\nSeptember 01, 2020.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">Update your email id and mobile number\r\nwith your stock broker / depository participant and receive OTP directly from\r\ndepository on your email id and/or mobile number to create pledge.<br>\r\nCheck your securities / MF / bonds in the consolidated account statement issued\r\nby <a href=\"https://nsdl.co.in/\">NSDL</a>/<a href=\"https://www.cdslindia.com/\">CDSL </a>every month.</span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">\r\nAttention Investors: SEBI has established an Online Dispute Resolution Portal\r\n(ODR Portal) for resolving disputes in the Indian Securities Market. This\r\ncircular streamlines the existing dispute resolution mechanism, offering online\r\nconciliation and arbitration, benefiting investors and listed companies. <a href=\"https://www.sebi.gov.in/legal/circulars/jul-2023/online-resolution-of-disputes-in-the-indian-securities-market_74794.html\">https://www.sebi.gov.in/legal/circulars/jul-2023/online-resolution-of-disputes-in-the-indian-securities-market_74794.html</a><br>\r\n<!--[if !supportLineBreakNewLine]--><br>\r\n<!--[endif]--><o:p></o:p></span></p><p class=\"MsoNoSpacing\"><span lang=\"EN-IN\">ODR portal for Investors -\r\n</span><a href=\"https://smartodr.in/login\">https://smartodr.in/login</a><a href=\"https://smartodr.in/login\"></a></p><p class=\"MsoNormal\"><span lang=\"EN-IN\">For regulatory updated please visit: <font color=\"#ffffff\"><a href=\"https://www.nseindia.com/\">NSE</a><span class=\"MsoHyperlink\"><a href=\"https://www.nseindia.com/\"> </a>|</span><font face=\"Hind Madurai, sans-serif\"><b>&nbsp;</b></font><a href=\"https://www.bseindia.com/\">BSE |&nbsp;</a><a href=\"https://www.sebi.gov.in/\">SEBI</a>&nbsp;|<span class=\"MsoHyperlink\">&nbsp;</span><a href=\"https://www.cdslindia.com/\">CDSL</a>&nbsp;| <a href=\"https://nsdl.co.in/\">NSDL </a>| <a href=\"https://evoting.cdslindia.com/Evoting/EvotingLogin\">CDSL E-Voting</a>&nbsp;</font></span></p><p class=\"MsoNoSpacing\">\r\n\r\n<span lang=\"EN-IN\" style=\"font-size:11.0pt;line-height:107%;font-family:&quot;Calibri&quot;,&quot;sans-serif&quot;;\r\nmso-ascii-theme-font:minor-latin;mso-fareast-font-family:Calibri;mso-fareast-theme-font:\r\nminor-latin;mso-hansi-theme-font:minor-latin;mso-bidi-font-family:&quot;Times New Roman&quot;;\r\nmso-bidi-theme-font:minor-bidi;mso-font-kerning:1.0pt;mso-ligatures:standardcontextual;\r\nmso-ansi-language:EN-IN;mso-fareast-language:EN-US;mso-bidi-language:AR-SA\">NSDL\r\nE-Voting: <a href=\"https://www.evoting.nsdl.com/eVotingWeb/commonhtmls/Login.jsp?userType=IN\">https://www.evoting.nsdl.com/eVotingWeb/commonhtmls/Login.jsp?userType=IN</a></span></p><p class=\"MsoNoSpacing\"><br><span lang=\"EN-IN\"><br><br></span></p>', 1, '2025-02-01 12:22:53');

-- --------------------------------------------------------

--
-- Table structure for table `openaccount`
--

CREATE TABLE `openaccount` (
  `id` int(11) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `device` text NOT NULL,
  `os` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `Is_Active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `openaccount`
--

INSERT INTO `openaccount` (`id`, `mobile`, `device`, `os`, `created_at`, `Is_Active`) VALUES
(2, '8070955900', 'Windows', NULL, '2025-02-04 01:37:30', 1),
(3, '8070244905', 'Windows', NULL, '2025-02-11 00:32:02', 1),
(4, '8070555655', 'Unknown Device', 'Windows', '2025-02-11 00:40:00', 1),
(5, '7506991991', 'Windows', NULL, '2025-03-17 09:19:12', 1),
(6, '9869610477', 'Android', NULL, '2025-03-25 10:09:38', 1),
(7, '9869610477', 'Android', NULL, '2025-03-25 10:10:02', 1),
(8, '7506991991', 'Windows', NULL, '2025-04-03 09:02:07', 1),
(9, '9664708185', 'Windows', NULL, '2025-04-03 09:04:05', 1),
(10, '9930722446', 'Windows', NULL, '2025-04-04 08:39:05', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pdf_files`
--

CREATE TABLE `pdf_files` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `pdf` varchar(255) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Is_Active` tinyint(1) NOT NULL DEFAULT 1,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pdf_files`
--

INSERT INTO `pdf_files` (`id`, `name`, `pdf`, `upload_date`, `Is_Active`, `category`) VALUES
(1, ' Investor Charter of DP', 'Investor Charter of DP.pdf', '2025-03-17 06:21:34', 1, 'Investor_Charter'),
(2, 'Investor Charter of Stock Exchanges', 'Investor Charter of Stock Exchanges.pdf', '2025-03-17 06:22:03', 1, 'Investor_Charter'),
(3, 'Most important Terms and Conditions', 'MITC.pdf', '2025-03-17 06:22:29', 1, 'MITC'),
(4, 'Investor Complain Data', 'BOG 11TH FEB 2025 FOR SITE INVESTER CHARTER (1).pdf', '2025-03-17 06:22:59', 1, 'Investor_Complaint_Data'),
(5, ' Chinese Wall Policy', 'Chinese Wall Policy.pdf', '2025-03-17 06:23:56', 1, 'Policy'),
(6, ' Client Unpaid Securities Pledgee Account Policy', 'Client Unpaid Securities Pledgee Account Policy.pdf', '2025-03-17 06:24:27', 1, 'Policy'),
(7, 'Hiring Policy', 'Hiring Policy.pdf', '2025-03-17 06:25:06', 1, 'Policy'),
(8, ' Insider Trading', 'Insider Trading.pdf', '2025-03-17 06:25:25', 1, 'Policy'),
(9, ' Internal Control Policy', 'Internal Control Policy.pdf', '2025-03-17 06:31:46', 1, 'Policy'),
(10, ' Investor Grievances Policy', 'Investor Grievances Policy.pdf', '2025-03-17 06:32:05', 1, 'Policy'),
(11, ' Know Your Customer', 'Know Your Customer.pdf', '2025-03-17 06:33:44', 1, 'Policy'),
(12, ' Outsourcing Policy', 'Outsourcing Policy.pdf', '2025-03-17 06:34:09', 1, 'Policy'),
(13, ' PMLA Policy -2024', 'PMLA Policy -2024.pdf', '2025-03-17 06:34:34', 1, 'Policy'),
(14, ' Policy for Unaunthetic News', 'Policy for Unaunthetic News.pdf', '2025-03-17 06:35:01', 1, 'Policy'),
(15, ' Policy on Client Code Modification', 'Policy on Client Code Modification.pdf', '2025-03-17 06:35:20', 1, 'Policy'),
(16, 'Policy on Incentive', 'Policy on Incentive.pdf', '2025-03-17 06:35:41', 1, 'Policy'),
(17, 'Policy on Inspection of Authorised Persons and Branch Offices', 'Policy on Inspection of Authorised Persons and Branch Offices.pdf', '2025-03-17 06:36:04', 1, 'Policy'),
(18, 'Policy on Maintenance and Preservation of records', 'Policy on Maintenance and Preservation of records.pdf', '2025-03-17 06:36:29', 1, 'Policy'),
(19, 'Policy on Management of Conflict of Interests', 'Policy on Management of Conflict of Interests.pdf', '2025-03-17 06:36:52', 1, 'Policy'),
(20, 'Policy on NISM-VII', 'Policy on NISM-VII.pdf', '2025-03-17 06:37:14', 1, 'Policy'),
(21, 'Policy on Pre Funded Instruments', 'Policy on Pre Funded Instruments.pdf', '2025-03-17 06:37:33', 1, 'Policy'),
(22, 'Policy on providing Facility of Voluntary Freezing', 'Policy on providing Facility of Voluntary Freezing.pdf', '2025-03-17 06:37:59', 1, 'Policy'),
(23, 'Policy Regarding Treatment of Inactive', 'Policy Regarding Treatment of Inactive.pdf', '2025-03-17 06:38:15', 1, 'Policy'),
(24, 'Privacy Policy', 'Privacy Policy.pdf', '2025-03-17 06:38:35', 1, 'Policy'),
(25, 'SOP- Nominees on Behalf of Incapacitated Investors', 'SOP- Nominees on Behalf of Incapacitated Investors .pdf', '2025-03-17 06:38:56', 1, 'Policy'),
(26, 'All in 1 - Margin Pledge, Repledge, Unpledge Invocation Request Form', 'All in 1 - Margin Pledge, Repledge, Unpledge Invocation Request Form.pdf', '2025-03-17 06:40:31', 1, 'Download_Form'),
(27, 'Account Modification Request Form', 'Account Modification Request Form.pdf', '2025-03-17 06:40:06', 1, 'Download_Form'),
(28, 'Account Closure Request Form', 'Account Closure Request Form.pdf', '2025-03-17 06:39:46', 1, 'Download_Form'),
(29, 'Application Form for Transposition', 'Application Form for Transposition.pdf', '2025-03-17 06:40:51', 1, 'Download_Form'),
(30, 'Dematerialization Request Form', 'Dematerialization Request Form.pdf', '2025-03-17 06:41:12', 1, 'Download_Form'),
(31, 'Invocation Request Form', 'Invocation Request Form.pdf', '2025-03-17 06:41:30', 1, 'Download_Form'),
(32, 'Margin Invocation Request Form', 'Margin Invocation Request Form.pdf', '2025-03-17 06:41:49', 1, 'Download_Form'),
(33, 'Rematerialization Request Form', 'Rematerialization Request Form.pdf', '2025-03-17 06:42:06', 1, 'Download_Form'),
(34, 'Repurchase Redemption Request Form', 'Repurchase Redemption Request Form.pdf', '2025-03-17 06:42:24', 1, 'Download_Form'),
(35, 'Transmission cum Dematerialization Form', 'Transmission cum Dematerialization Form.pdf', '2025-03-17 06:42:40', 1, 'Download_Form'),
(36, 'Transmission Request Form - Death of Sole Holder', 'TRANSMISSION REQUEST FORM - Death of Sole Holder.pdf', '2025-03-17 06:43:00', 1, 'Download_Form'),
(37, 'Transmission Request Form - Incase of death of one or more', 'Transmission Request Form - Incase of death of one or more.pdf', '2025-03-17 06:43:16', 1, 'Download_Form'),
(38, 'List of Authorised Persons (AP) ', 'List of AP.pdf', '2025-03-17 11:45:55', 0, 'Authorised_Persons'),
(39, 'List of Cancelled APs', 'List of Cancelled AP.pdf', '2025-03-17 11:46:45', 1, 'Cancelled_APs'),
(40, 'List of Authorised Persons', 'List of AP.pdf', '2025-03-18 11:00:46', 1, 'Authorised_Persons'),
(41, 'Advisory for Investors', 'Advisory for Investors.pdf', '2025-03-18 12:05:46', 1, 'MITC'),
(42, 'Guidance Note Dos and Don\'ts Trading and Demat Services', 'GUIDANCE_NOTE_DOs_AND_DONTs_TRADING_AND_DEMAT_SERVICES.pdf', '2025-03-18 12:06:27', 1, 'MITC'),
(43, 'Online Dispute Desolution in Securities Market - SEBI - 31st July 2023', 'Online Dispute Desolution in Securities Market - SEBI - 31st July 2023.pdf', '2025-03-18 12:06:41', 1, 'MITC'),
(44, 'Online Dispute Resolution in Securities Market - SEBI - 4th Aug 2023', 'Online Dispute Resolution in Securities Market - SEBI - 4th Aug 2023.pdf', '2025-03-18 12:06:56', 1, 'MITC'),
(45, 'Rights and Obligations of Beneficial Owner and Depository Participant', 'Rights and Obligations of Beneficial Owner and Depository Participant.pdf', '2025-03-18 12:07:37', 1, 'MITC'),
(46, 'Policies and Procedures', 'POLICIES AND PROCEDURES.pdf', '2025-03-18 12:07:16', 1, 'MITC'),
(47, 'Right Obligations/Stock Brokers \n', 'Rights_Obligations_Jan2020.pdf', '2025-03-18 12:08:11', 1, 'MITC'),
(48, 'Risk Disclosure', 'Risk Disclosure_Jan2020.pdf', '2025-03-18 12:08:31', 1, 'MITC'),
(49, 'Margin Pledge Repledge Request Form', 'Margin Pledge Repledge Request Form.pdf', '2025-03-20 09:57:36', 1, 'Download_Form'),
(50, 'Margin Unpledge Request Form', 'Margin Unpledge Request Form.pdf', '2025-03-20 09:58:22', 1, 'Download_Form'),
(51, 'Pledge Request Form ', 'Pledge Request Form .pdf', '2025-03-20 09:58:52', 1, 'Download_Form'),
(52, 'Unpledge Request Form ', 'Unpledge Request Form .pdf', '2025-03-20 09:59:16', 1, 'Download_Form'),
(53, 'Risk Managment P', 'Risk Managment Policy.pdf', '2025-03-24 10:51:15', 0, 'Policy'),
(54, 'Risk Managment Policy', 'Risk Managment Policy.pdf', '2025-03-24 10:52:22', 1, 'Policy');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `id` int(11) NOT NULL,
  `AdminUserName` varchar(255) DEFAULT NULL,
  `AdminPassword` varchar(255) DEFAULT NULL,
  `AdminEmailId` varchar(255) DEFAULT NULL,
  `userType` int(11) DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`id`, `AdminUserName`, `AdminPassword`, `AdminEmailId`, `userType`, `CreationDate`, `UpdationDate`) VALUES
(1, 'admin', 'f925916e2754e5e03f75dd58a5733251', 'phpgurukulofficial@gmail.com', 1, '2021-05-26 13:00:00', '2021-11-11 10:53:15'),
(3, 'subadmin', 'f925916e2754e5e03f75dd58a5733251', 'sudamin@gmail.in', 0, '2021-11-10 12:58:11', NULL),
(4, 'suadmin2', 'f925916e2754e5e03f75dd58a5733251', 'sbadmin@test.com', 0, '2021-11-10 12:58:32', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `footer`
--
ALTER TABLE `footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `openaccount`
--
ALTER TABLE `openaccount`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pdf_files`
--
ALTER TABLE `pdf_files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `AdminUserName` (`AdminUserName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `footer`
--
ALTER TABLE `footer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `openaccount`
--
ALTER TABLE `openaccount`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pdf_files`
--
ALTER TABLE `pdf_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=261;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;