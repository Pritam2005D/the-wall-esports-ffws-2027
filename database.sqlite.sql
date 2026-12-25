PRAGMA foreign_keys = ON;

CREATE TABLE tournaments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  status TEXT NOT NULL CHECK(status IN ('UPCOMING','LIVE','COMPLETED')),
  start_date TEXT NOT NULL,
  end_date TEXT,
  prize_pool TEXT DEFAULT 'TBA',
  slot_limit INTEGER DEFAULT 12
);

CREATE TABLE teams (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  tournament_id INTEGER NOT NULL,
  team_name TEXT NOT NULL UNIQUE,
  captain_contact TEXT NOT NULL,
  discord_handle TEXT NOT NULL,
  nationality_confirmed INTEGER NOT NULL DEFAULT 1,
  proof_type TEXT NOT NULL,
  status TEXT NOT NULL CHECK(status IN ('PENDING','APPROVED','REJECTED','DISQUALIFIED')),
  created_at TEXT DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE
);

CREATE TABLE players (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  team_id INTEGER NOT NULL,
  ign TEXT NOT NULL UNIQUE,
  uid TEXT NOT NULL UNIQUE,
  level INTEGER NOT NULL,
  rank_name TEXT NOT NULL,
  age INTEGER NOT NULL,
  nationality TEXT NOT NULL DEFAULT 'India',
  role TEXT NOT NULL CHECK(role IN ('MAIN','SUB','CAPTAIN')),
  FOREIGN KEY(team_id) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TABLE matches (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  tournament_id INTEGER NOT NULL,
  match_number INTEGER NOT NULL,
  map_name TEXT NOT NULL,
  match_date TEXT NOT NULL,
  FOREIGN KEY(tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE
);

CREATE TABLE match_results (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  match_id INTEGER NOT NULL,
  team_id INTEGER NOT NULL,
  placement INTEGER NOT NULL,
  kills INTEGER NOT NULL DEFAULT 0,
  placement_points INTEGER NOT NULL,
  kill_points INTEGER NOT NULL,
  total_points INTEGER NOT NULL,
  UNIQUE(match_id, team_id),
  FOREIGN KEY(match_id) REFERENCES matches(id) ON DELETE CASCADE,
  FOREIGN KEY(team_id) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TABLE infractions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  team_id INTEGER NOT NULL,
  offense_type TEXT NOT NULL,
  severity TEXT NOT NULL CHECK(severity IN ('MINOR','MAJOR','REPEAT')),
  details TEXT,
  points_reduced INTEGER DEFAULT 0,
  created_at TEXT DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(team_id) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TABLE admins (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  display_name TEXT NOT NULL
);

INSERT INTO tournaments VALUES (1,'FFWS INDIA 2027 Finals','LIVE','2027-01-10','2027-01-28','INR 25,00,000',12);
INSERT INTO admins(username,password_hash,display_name) VALUES ('admin','$2b$10$4OOW70/JlMsOcaP26OU3vetvefIlXSMlHYCCH5Xc9Ul1HIZoGvnKi','TWE Control Admin');

INSERT INTO teams(tournament_id,team_name,captain_contact,discord_handle,nationality_confirmed,proof_type,status) VALUES
(1,'Shadow Circuit','captain@twe.in','ShadowCap#101',1,'Student ID Card','APPROVED'),
(1,'Crimson Unit','crimson@twe.in','Crimson#202',1,'Passport','APPROVED'),
(1,'Nova Killers','nova@twe.in','Nova#303',1,'Driving License','APPROVED'),
(1,'Rogue Phoenix','rogue@twe.in','Rogue#404',1,'Student ID Card','APPROVED'),
(1,'Vortex Army','vortex@twe.in','Vortex#505',1,'Passport','APPROVED'),
(1,'Titan Ops','titan@twe.in','Titan#606',1,'Student ID Card','APPROVED'),
(1,'Blitz Ravens','blitz@twe.in','Blitz#707',1,'Driving License','APPROVED'),
(1,'Inferno Core','inferno@twe.in','Inferno#808',1,'Student ID Card','APPROVED'),
(1,'Cyber Wolves','wolves@twe.in','Wolves#909',1,'Passport','APPROVED'),
(1,'Neon Raiders','raiders@twe.in','Neon#111',1,'Student ID Card','APPROVED'),
(1,'Iron Legion','legion@twe.in','Legion#222',1,'Driving License','APPROVED'),
(1,'Apex Syndicate','apex@twe.in','Apex#333',1,'Passport','PENDING');

INSERT INTO players(team_id,ign,uid,level,rank_name,age,nationality,role) VALUES
(1,'ShadowAce','FF1001001',72,'Heroic',21,'India','CAPTAIN'),(1,'CircuitX','FF1001002',68,'Diamond IV',20,'India','MAIN'),(1,'GhostByte','FF1001003',61,'Platinum I',19,'India','MAIN'),(1,'NullOps','FF1001004',55,'Platinum III',22,'India','MAIN'),(1,'PixelGhost','FF1001005',48,'Gold I',18,'India','SUB'),
(2,'CrimsonBolt','FF2002001',70,'Heroic',23,'India','CAPTAIN'),(2,'BloodRush','FF2002002',66,'Diamond II',21,'India','MAIN'),(2,'RedVector','FF2002003',60,'Platinum I',20,'India','MAIN'),(2,'Scarlet','FF2002004',58,'Platinum II',19,'India','MAIN'),
(3,'NovaPrime','FF3003001',74,'Grandmaster',22,'India','CAPTAIN'),(3,'StarDust','FF3003002',69,'Diamond I',21,'India','MAIN'),(3,'CosmicRay','FF3003003',64,'Diamond IV',20,'India','MAIN'),(3,'OrbitZero','FF3003004',59,'Platinum I',18,'India','MAIN'),(3,'Meteor','FF3003005',45,'Platinum III',17,'India','SUB'),
(4,'RogueKing','FF4004001',71,'Heroic',24,'India','CAPTAIN'),(4,'AshWing','FF4004002',67,'Diamond III',22,'India','MAIN'),(4,'WildCard','FF4004003',62,'Diamond IV',21,'India','MAIN'),(4,'GhostRogue','FF4004004',57,'Platinum I',20,'India','MAIN'),
(5,'Vortex01','FF5005001',73,'Heroic',20,'India','CAPTAIN'),(5,'Whirlwind','FF5005002',65,'Diamond II',19,'India','MAIN'),(5,'Cyclone','FF5005003',63,'Diamond IV',18,'India','MAIN'),(5,'DarkSpin','FF5005004',56,'Platinum II',21,'India','MAIN'),(5,'EyeStorm','FF5005005',43,'Platinum I',17,'India','SUB'),
(6,'TitanLord','FF6006001',75,'Grandmaster',25,'India','CAPTAIN'),(6,'BruteX','FF6006002',70,'Heroic',23,'India','MAIN'),(6,'StoneWall','FF6006003',64,'Diamond I',22,'India','MAIN'),(6,'Colossus','FF6006004',60,'Diamond III',20,'India','MAIN'),
(7,'Blitz99','FF7007001',69,'Heroic',21,'India','CAPTAIN'),(7,'RapidFire','FF7007002',66,'Diamond II',19,'India','MAIN'),(7,'QuickScope','FF7007003',58,'Platinum I',20,'India','MAIN'),(7,'RushMode','FF7007004',54,'Platinum II',18,'India','MAIN'),
(8,'InfernoX','FF8008001',68,'Diamond I',22,'India','CAPTAIN'),(8,'FlameKing','FF8008002',62,'Diamond IV',20,'India','MAIN'),(8,'AshLord','FF8008003',57,'Platinum I',19,'India','MAIN'),(8,'HeatWave','FF8008004',51,'Platinum II',18,'India','MAIN'),
(9,'CyberAlpha','FF9009001',67,'Diamond I',21,'India','CAPTAIN'),(9,'DataWolf','FF9009002',64,'Diamond II',20,'India','MAIN'),(9,'Glitch','FF9009003',61,'Diamond IV',18,'India','MAIN'),(9,'ByteBite','FF9009004',52,'Platinum I',17,'India','MAIN'),
(10,'NeonFlash','FF1010101',66,'Diamond I',23,'India','CAPTAIN'),(10,'LaserX','FF1010102',61,'Diamond III',21,'India','MAIN'),(10,'GlowZone','FF1010103',55,'Platinum I',20,'India','MAIN'),(10,'Electric','FF1010104',49,'Platinum II',19,'India','MAIN'),
(11,'IronChief','FF1111111',65,'Diamond II',24,'India','CAPTAIN'),(11,'SteelX','FF1111112',60,'Diamond IV',22,'India','MAIN'),(11,'ArmorUp','FF1111113',56,'Platinum I',20,'India','MAIN'),(11,'Forge','FF1111114',50,'Platinum II',18,'India','MAIN'),
(12,'ApexZero','FF1212121',64,'Diamond II',23,'India','CAPTAIN'),(12,'EliteMark','FF1212122',59,'Diamond IV',21,'India','MAIN'),(12,'TopFloor','FF1212123',53,'Platinum I',19,'India','MAIN'),(12,'FinalBoss','FF1212124',48,'Platinum II',18,'India','MAIN');

INSERT INTO matches(tournament_id,match_number,map_name,match_date) VALUES
(1,1,'Bermuda','2025-09-12 18:00:00'),(1,2,'Kalahari','2025-09-12 20:00:00'),(1,3,'Purgatory','2025-09-13 18:30:00');

INSERT INTO match_results(match_id,team_id,placement,kills,placement_points,kill_points,total_points) VALUES
(1,1,1,8,12,8,20),(1,2,2,6,9,6,15),(1,3,3,7,8,7,15),(1,4,4,5,7,5,12),(1,5,5,4,6,4,10),(1,6,6,3,5,3,8),(1,7,7,3,4,3,7),(1,8,8,2,3,2,5),(1,9,9,2,2,2,4),(1,10,10,1,1,1,2),(1,11,11,1,0,1,1),(1,12,12,0,0,0,0),
(2,1,3,5,8,5,13),(2,2,1,4,12,4,16),(2,3,5,7,6,7,13),(2,4,2,4,9,4,13),(2,5,4,5,7,5,12),(2,6,6,4,5,4,9),(2,7,8,3,3,3,6),(2,8,7,2,4,2,6),(2,9,10,2,1,2,3),(2,10,9,1,2,1,3),(2,11,12,1,0,1,1),(2,12,11,0,0,0,0),
(3,1,1,6,12,6,18),(3,2,4,5,7,5,12),(3,3,2,4,9,4,13),(3,4,3,3,8,3,11),(3,5,6,5,5,5,10),(3,6,5,3,6,3,9),(3,7,8,4,3,4,7),(3,8,7,2,4,2,6),(3,9,9,2,2,2,4),(3,10,10,1,1,1,2),(3,11,11,1,0,1,1),(3,12,12,0,0,0,0);

INSERT INTO infractions(team_id,offense_type,severity,details,points_reduced) VALUES
(12,'Intentional disconnect','MINOR','Player disconnected before match restart and rejoined late.',1),
(8,'Unauthorized streaming','MAJOR','Team member broadcast match without referee authorization.',0),
(7,'Repeat conduct warning','REPEAT','Second reported minor offense in the tournament.',3);

-- Planned 300-row performance dataset: 25 matches x 12 teams.
INSERT INTO matches(tournament_id,match_number,map_name,match_date) VALUES
(1,4,'Bermuda','2027-01-14 18:00:00'),(1,5,'Kalahari','2027-01-14 19:30:00'),
(1,6,'Purgatory','2027-01-14 21:00:00'),(1,7,'Bermuda','2027-01-15 18:00:00'),
(1,8,'Kalahari','2027-01-15 19:30:00'),(1,9,'Purgatory','2027-01-15 21:00:00'),
(1,10,'Bermuda','2027-01-16 18:00:00'),(1,11,'Kalahari','2027-01-16 19:30:00'),
(1,12,'Purgatory','2027-01-16 21:00:00'),(1,13,'Bermuda','2027-01-17 18:00:00'),
(1,14,'Kalahari','2027-01-17 19:30:00'),(1,15,'Purgatory','2027-01-17 21:00:00'),
(1,16,'Bermuda','2027-01-18 18:00:00'),(1,17,'Kalahari','2027-01-18 19:30:00'),
(1,18,'Purgatory','2027-01-18 21:00:00'),(1,19,'Bermuda','2027-01-19 18:00:00'),
(1,20,'Kalahari','2027-01-19 19:30:00'),(1,21,'Purgatory','2027-01-19 21:00:00'),
(1,22,'Bermuda','2027-01-20 18:00:00'),(1,23,'Kalahari','2027-01-20 19:30:00'),
(1,24,'Purgatory','2027-01-20 21:00:00'),(1,25,'Bermuda','2027-01-21 18:00:00');

WITH RECURSIVE
match_numbers(match_id) AS (
  VALUES(4)
  UNION ALL
  SELECT match_id + 1 FROM match_numbers WHERE match_id < 25
),
teams(team_id) AS (
  VALUES(1)
  UNION ALL
  SELECT team_id + 1 FROM teams WHERE team_id < 12
),
performance AS (
  SELECT
    match_id,
    team_id,
    ((team_id * 7 + match_id * 5 - 1) % 12) + 1 AS placement,
    ((team_id * 3 + match_id * 2) % 11) AS kills
  FROM match_numbers CROSS JOIN teams
)
INSERT INTO match_results(match_id,team_id,placement,kills,placement_points,kill_points,total_points)
SELECT
  match_id, team_id, placement, kills,
  CASE placement
    WHEN 1 THEN 12 WHEN 2 THEN 9 WHEN 3 THEN 8 WHEN 4 THEN 7
    WHEN 5 THEN 6 WHEN 6 THEN 5 WHEN 7 THEN 4 WHEN 8 THEN 3
    WHEN 9 THEN 2 WHEN 10 THEN 1 ELSE 0
  END AS placement_points,
  kills AS kill_points,
  CASE placement
    WHEN 1 THEN 12 WHEN 2 THEN 9 WHEN 3 THEN 8 WHEN 4 THEN 7
    WHEN 5 THEN 6 WHEN 6 THEN 5 WHEN 7 THEN 4 WHEN 8 THEN 3
    WHEN 9 THEN 2 WHEN 10 THEN 1 ELSE 0
  END + kills AS total_points
FROM performance;
