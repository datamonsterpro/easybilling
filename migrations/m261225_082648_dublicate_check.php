<?php

use yii\db\Migration;

class m261225_082648_dublicate_check extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {       
        $this->execute("ALTER TABLE `duplicate_check` 
ADD CONSTRAINT `fk_dc_p`
  FOREIGN KEY (`project_id`)
  REFERENCES `project` (`id`)
  ON DELETE CASCADE
  ON UPDATE CASCADE;
");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261225_082648_dublicate_check cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261225_082648_dublicate_check cannot be reverted.\n";

        return false;
    }
    */
}
