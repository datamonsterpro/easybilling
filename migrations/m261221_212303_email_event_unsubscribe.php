<?php

use yii\db\Migration;

class m261221_212303_email_event_unsubscribe extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("ALTER TABLE `email_event_unsubscribe` RENAME TO  `email_event_unfolowed` ;");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261221_212303_email_event_unsubscribe cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261221_212303_email_event_unsubscribe cannot be reverted.\n";

        return false;
    }
    */
}
