<?php

use yii\db\Migration;

class m261225_083159_webhook_log extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {   
        $this->execute("CREATE TABLE `webhook_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED NOT NULL,
  `url` TEXT NOT NULL,
  `method` VARCHAR(100) NOT NULL,
  `request_body` TEXT NULL,
  `response_code` INT UNSIGNED NULL,
  `response_body` TEXT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_c` (`created_at` ASC),
  INDEX `fk_wl_p_idx` (`project_id` ASC),
  CONSTRAINT `fk_wl_p`
    FOREIGN KEY (`project_id`)
    REFERENCES `easybilling`.`project` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE);
");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261225_083159_webhook_log cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261225_083159_webhook_log cannot be reverted.\n";

        return false;
    }
    */
}
