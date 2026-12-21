<?php

use yii\db\Migration;

class m261221_211951_email_event_unsubscribe extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("CREATE TABLE `email_event_unsubscribe` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED NOT NULL,
  `customer_id` INT UNSIGNED NOT NULL,
  `event_id` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `idx_pce` (`project_id` ASC, `customer_id` ASC, `event_id` ASC),
  INDEX `fk_eeuc_c_idx` (`customer_id` ASC),
  CONSTRAINT `fk_eeuc_c`
    FOREIGN KEY (`customer_id`)
    REFERENCES `customer` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE);
");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261221_211951_email_event_unsubscribe cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261221_211951_email_event_unsubscribe cannot be reverted.\n";

        return false;
    }
    */
}
