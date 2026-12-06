/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `biomes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `climate` varchar(50) NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `biomes` VALUES
(1,'Forest','Temperate','Ancient woods with thick canopy and hidden trails.'),
(2,'Crypt','Cold','Forgotten burial halls beneath the old kingdom.'),
(3,'Caves','Cool','Deep winding tunnels and underground lakes.'),
(4,'Mountains','Alpine','Jagged peaks, thin air and dragon lairs.'),
(5,'Swamp','Humid','Foggy wetlands full of mud and strange lights.');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `monsters` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `biomeId` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `danger` tinyint(3) unsigned NOT NULL,
  `hp` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_monsters_biome` (`biomeId`),
  CONSTRAINT `fk_monsters_biome` FOREIGN KEY (`biomeId`) REFERENCES `biomes` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `monsters` VALUES
(1,1,'Goblin Scout',1,7),
(2,2,'Skeleton Archer',2,13),
(3,1,'Dire Wolf',3,37),
(4,3,'Cave Troll',6,84),
(5,4,'Red Dragon',9,200);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
INSERT INTO `users` VALUES
(1,'admin','$2y$10$GHcMxv23wzlbUd5e0tim5.qJ0D6TAGJya0u1qe41U2lyZetKiawf.','admin'),
(2,'user','$2y$10$K2Q6jXoOVfpO2HbVxHz1yOz8wnn1/0YUn8cUAqdkWGRp4wJpmMpb2','user');
