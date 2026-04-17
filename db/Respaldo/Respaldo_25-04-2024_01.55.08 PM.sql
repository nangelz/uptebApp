SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
--
-- Database: `uptebapp`
--




CREATE TABLE `groups` (
  `id_group` int(11) NOT NULL AUTO_INCREMENT,
  `name_group` varchar(100) NOT NULL,
  `group_description` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date_creater` datetime NOT NULL,
  PRIMARY KEY (`name_group`),
  UNIQUE KEY `id_group` (`id_group`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `groups_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;






CREATE TABLE `history` (
  `hist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `history_date` datetime DEFAULT NULL,
  `history_action` varchar(200) DEFAULT NULL,
  `history_note` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`hist_id`),
  KEY `historyuser` (`user_id`),
  CONSTRAINT `historyuser` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;






CREATE TABLE `info_user` (
  `infoUs_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name_us` varchar(200) DEFAULT NULL,
  `user_lastname` varchar(180) DEFAULT NULL,
  PRIMARY KEY (`infoUs_id`),
  KEY `infouser` (`user_id`),
  CONSTRAINT `infouser` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO info_user VALUES
("5","1","jose","Castrillo"),
("6","2","Jose Angel","Castrillo Zamora"),
("7","3","edwar","camacho");




CREATE TABLE `member_groups` (
  `id_member` int(11) NOT NULL,
  `name_group` varchar(200) NOT NULL,
  `user_id` int(100) NOT NULL,
  `datos_group` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`datos_group`)),
  KEY `user_id` (`user_id`),
  KEY `name_group` (`name_group`),
  CONSTRAINT `member_groups_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `groups` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `member_groups_ibfk_2` FOREIGN KEY (`name_group`) REFERENCES `groups` (`name_group`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;






CREATE TABLE `permission` (
  `perm_id` int(11) NOT NULL AUTO_INCREMENT,
  `perm_mod` varchar(10) NOT NULL,
  `perm_desc` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`perm_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO permission VALUES
("1","USR","Get users"),
("2","USR","Delete users"),
("3","USR","Save users");




CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_code` varchar(100) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `role_descripcion` varchar(180) DEFAULT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO roles VALUES
("1","ADM","Administrador","superuser"),
("2","USR","usuario","Usuarios normales");




CREATE TABLE `roles_permissions` (
  `role_p` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `perm_id` int(11) NOT NULL,
  PRIMARY KEY (`role_p`),
  KEY `rolpermission` (`role_id`),
  KEY `permission` (`perm_id`),
  CONSTRAINT `permission` FOREIGN KEY (`perm_id`) REFERENCES `permission` (`perm_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rolpermission` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;






CREATE TABLE `security_user` (
  `security_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `quest_1` varchar(150) DEFAULT NULL,
  `quest_2` varchar(150) DEFAULT NULL,
  `answer_1` varchar(150) DEFAULT NULL,
  `answer_2` varchar(150) DEFAULT NULL,
  `attemp` int(10) NOT NULL,
  PRIMARY KEY (`security_id`),
  KEY `securityuser` (`user_id`),
  CONSTRAINT `securityuser` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO security_user VALUES
("1","1","comida favorita","color favorito","arroz","azul","0");




CREATE TABLE `sessions` (
  `sess_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sess_date` datetime DEFAULT NULL,
  `sess_device` varchar(200) DEFAULT NULL,
  `sess_ip` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`sess_id`),
  KEY `sessionuser` (`user_id`),
  CONSTRAINT `sessionuser` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;






CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL,
  `user_email` varchar(200) DEFAULT NULL,
  `user_password` varchar(255) DEFAULT NULL,
  `fecha_alta` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_user` varchar(20) DEFAULT 'activo',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  KEY `roleuser` (`role_id`),
  CONSTRAINT `roleuser` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


INSERT INTO users VALUES
("1","admin","1","nangeljosue8@gmail.com","$2y$10$i0TN4EkNSM9e6zecCOKFpOQflC9HfwyRVGkWvZ4WTcAs3EvtwN58y","2024-04-24 21:52:00","activo"),
("2","joseangel","2","nangeljosue8@gmail.com","$2y$10$AppzKXCv0gSX.frUZULZjeBlZ9gJpagrWGb.dmw9rdV/MwrQNDGJe","2024-04-24 21:52:01","activo"),
("3","edwardito","1","shadow@gmail.com","$2y$10$8blGN9NpcVW5HaL76b94M.bTINd9ULuFPuiEu535ziNUdQSb1Capm","2024-04-25 11:56:19","activo");




/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;