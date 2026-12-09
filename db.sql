-- ============================================================================
--  AUA / AWA — Abroad Universiti Agency · Structure de la base de données
--  Base : aua_awa (MySQL, XAMPP local)
--
--  ⚠️ FICHIER DE RÉFÉRENCE UNIQUEMENT — IL N'EST PAS NÉCESSAIRE DE L'IMPORTER.
--  L'application (index.php) crée et met à jour ces tables AUTOMATIQUEMENT
--  au premier chargement (CREATE TABLE IF NOT EXISTS + migrations ALTER TABLE).
--  Ce fichier sert seulement à documenter / vérifier la structure.
--
--  Pour une SAUVEGARDE de vos vraies données (candidats, paiements…) :
--  phpMyAdmin → base « aua_awa » → Exporter → Exécuter.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS aua_awa CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE aua_awa;

-- ----------------------------------------------------------------------------
-- users : tous les comptes (admin, agents, candidats/clients)
--   role : 'admin' | 'agent' | 'client'
--   sys  : 'aua' (études) | 'awa' (emploi)
--   csign : contrat de prestation ('none' = non signé, 'ok' = bien signé)
--   cfile : fichier de la signature / du contrat signé (PNG, PDF…)
--   cat   : date de signature du contrat
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  email VARCHAR(160) UNIQUE,
  pass VARCHAR(255),
  role VARCHAR(10),
  sys VARCHAR(3),
  matricule VARCHAR(24) NULL,
  status VARCHAR(10) DEFAULT 'active',
  phone VARCHAR(40) NULL,
  csign VARCHAR(12) DEFAULT 'none',
  cfile VARCHAR(60) NULL,
  cat VARCHAR(19) NULL
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- unis : partenaires universités (AUA) — montants, dossiers à fournir, deadline
--   dl_offer : deadline offer letter (candidat en rouge après cette date)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS unis(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  country VARCHAR(40),
  fees VARCHAR(60),
  tuition VARCHAR(60),
  fields TEXT,
  reqdocs TEXT,
  paynum VARCHAR(60) NULL,
  a_cand VARCHAR(30) NULL,
  a_univ VARCHAR(30) NULL,
  a_hous VARCHAR(30) NULL,
  a_cur VARCHAR(4) NULL,
  u_cand VARCHAR(30) NULL,
  u_univ VARCHAR(30) NULL,
  u_hous VARCHAR(30) NULL,
  dl_offer VARCHAR(10) NULL
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- apps : les dossiers de candidature (étape en cours, université, rentrée…)
--   step : étape actuelle du pipeline (1 à 11 pour AUA, 1 à 5 pour AWA)
--   rentree : date de rentrée saisie par l'admin (affichée au candidat)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS apps(
  id INT AUTO_INCREMENT PRIMARY KEY,
  sys VARCHAR(3),
  user_id INT,
  agent_id INT NULL,
  origin VARCHAR(12),
  uni_id INT NULL,
  level VARCHAR(20),
  field VARCHAR(100),
  job_id INT NULL,
  step INT DEFAULT 1,
  t0 VARCHAR(19) NULL,
  created VARCHAR(19),
  rentree VARCHAR(30) NULL
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- pays : les paiements (kind : cand/agency/univ/hous/agency2…)
--   via : 'agent' | 'direct' — inv : numéro de facture (FAC-AG-…)
--   vat : date de validation — vby : validé par
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pays(
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT,
  kind VARCHAR(10),
  method VARCHAR(10),
  ref VARCHAR(100),
  file VARCHAR(60) NULL,
  amount VARCHAR(30),
  cur VARCHAR(4),
  status VARCHAR(12) DEFAULT 'pending',
  inv VARCHAR(30) NULL,
  vat VARCHAR(19) NULL,
  vby VARCHAR(120) NULL,
  pname VARCHAR(120) NULL,
  pphone VARCHAR(40) NULL,
  via VARCHAR(10) NULL
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- docs : les documents des dossiers (passeport, CV, Offer Letter, billet…)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS docs(
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT,
  name VARCHAR(200),
  file VARCHAR(60) NULL,
  status VARCHAR(10) DEFAULT 'none'
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- jobs : offres d'emploi (partenaires AWA)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS jobs(
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40),
  title VARCHAR(160),
  company VARCHAR(160),
  descr TEXT,
  salary VARCHAR(60),
  perks VARCHAR(200),
  permit VARCHAR(30)
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- houses : catalogue de logement (par partenaire université)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS houses(
  id INT AUTO_INCREMENT PRIMARY KEY,
  uni_id INT,
  name VARCHAR(160),
  price VARCHAR(40),
  descr VARCHAR(255),
  photo VARCHAR(60) NULL
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- logs : historique des actions sur chaque dossier
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS logs(
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_id INT,
  who VARCHAR(120),
  what VARCHAR(255),
  `at` VARCHAR(19)
) CHARACTER SET utf8mb4;

-- ----------------------------------------------------------------------------
-- meta : réglages et fichiers système (contrat officiel uploadé, version texte…)
--   k='contrat'     → fichier du contrat officiel (Word / PDF uploadé par l'admin)
--   k='contrat_txt' → texte du contrat modifiable dans le panneau admin
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS meta(
  k VARCHAR(40) PRIMARY KEY,
  v TEXT
) CHARACTER SET utf8mb4;
