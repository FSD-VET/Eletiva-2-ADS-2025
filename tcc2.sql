-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema tcc2
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema tcc2
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `tcc2` DEFAULT CHARACTER SET utf8 ;
USE `tcc2` ;

-- -----------------------------------------------------
-- Table `tcc2`.`eventos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`eventos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` LONGTEXT NOT NULL,
  `data_inicio` DATETIME(2) NOT NULL,
  `data_fim` DATETIME(2) NOT NULL,
  `local` TEXT(100) NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`classificacoes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`classificacoes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tipo_class` VARCHAR(100) NOT NULL,
  `intervalo_min` INT NOT NULL,
  `intervalo_max` INT NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`avaliacoes`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`avaliacoes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `data_avaliacao` DATE NOT NULL,
  `pontuacao_total` INT NULL,
  `classificacoes_id` INT NOT NULL,
  `eventos_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_avaliacoes_classificacoes1_idx` (`classificacoes_id` ASC),
  INDEX `fk_avaliacoes_eventos1_idx` (`eventos_id` ASC),
  CONSTRAINT `fk_avaliacoes_classificacoes1`
    FOREIGN KEY (`classificacoes_id`)
    REFERENCES `mydb`.`classificacoes` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_avaliacoes_eventos1`
    FOREIGN KEY (`eventos_id`)
    REFERENCES `mydb`.`eventos` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`tipo_riscos`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`tipo_riscos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `risco` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`respostas_avaliacao`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`respostas_avaliacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `valor_atribuido` INT NOT NULL,
  `avaliacoes_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_respostas_avaliacao_avaliacoes1_idx` (`avaliacoes_id` ASC),
  CONSTRAINT `fk_respostas_avaliacao_avaliacoes1`
    FOREIGN KEY (`avaliacoes_id`)
    REFERENCES `mydb`.`avaliacoes` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`criterios`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`criterios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` LONGTEXT NOT NULL,
  `peso` DECIMAL(5,2) NULL,
  `tipo_riscos_id` INT NOT NULL,
  `respostas_avaliacao_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_criterios_tipo_riscos1_idx` (`tipo_riscos_id` ASC),
  INDEX `fk_criterios_respostas_avaliacao1_idx` (`respostas_avaliacao_id` ASC),
  CONSTRAINT `fk_criterios_tipo_riscos1`
    FOREIGN KEY (`tipo_riscos_id`)
    REFERENCES `mydb`.`tipo_riscos` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_criterios_respostas_avaliacao1`
    FOREIGN KEY (`respostas_avaliacao_id`)
    REFERENCES `mydb`.`respostas_avaliacao` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`tipo_criterios`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`tipo_criterios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` VARCHAR(200) NOT NULL,
  `valor` INT NOT NULL,
  `criterios_id` INT NOT NULL,
  `respostas_avaliacao_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_tipo_criterios_criterios1_idx` (`criterios_id` ASC),
  INDEX `fk_tipo_criterios_respostas_avaliacao1_idx` (`respostas_avaliacao_id` ASC),
  CONSTRAINT `fk_tipo_criterios_criterios1`
    FOREIGN KEY (`criterios_id`)
    REFERENCES `mydb`.`criterios` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_tipo_criterios_respostas_avaliacao1`
    FOREIGN KEY (`respostas_avaliacao_id`)
    REFERENCES `mydb`.`respostas_avaliacao` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `tcc2`.`planos_mitigacao`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `tcc2`.`planos_mitigacao` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `descricao` LONGTEXT NULL,
  `data_criacao` DATE NULL,
  `avaliacoes_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_planos_mitigacao_avaliacoes1_idx` (`avaliacoes_id` ASC),
  CONSTRAINT `fk_planos_mitigacao_avaliacoes1`
    FOREIGN KEY (`avaliacoes_id`)
    REFERENCES `mydb`.`avaliacoes` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
