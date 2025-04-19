<?php

use yii\db\Migration;

class m250419_070650_create_tabla_genero extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%genero}}', [
            'id' => $this->smallInteger(6)->unsigned()->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'genero_nombre' => $this->string(45)->notNull()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%genero}}');
    }

}
