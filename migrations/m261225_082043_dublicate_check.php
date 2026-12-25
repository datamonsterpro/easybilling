<?php

use yii\db\Migration;

class m261225_082043_dublicate_check extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("CREATE TABLE `dublicate_check` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `project_id` INT UNSIGNED NOT NULL,
  `hash` VARCHAR(32) NOT NULL,
  `content` TEXT NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_c` (`created_at` ASC),
  UNIQUE INDEX `idx_p_h` (`project_id` ASC, `hash` ASC));
");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261225_082043_dublicate_check cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261225_082043_dublicate_check cannot be reverted.\n";

        return false;
    }
    */
}
