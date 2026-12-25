<?php

use yii\db\Migration;

class m261225_082257_dublicate_check extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("ALTER TABLE `dublicate_check` RENAME TO  `duplicate_check` ;");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261225_082257_dublicate_check cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261225_082257_dublicate_check cannot be reverted.\n";

        return false;
    }
    */
}
