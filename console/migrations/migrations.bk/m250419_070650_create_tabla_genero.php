<?php

use yii\db\Migration;

class m250419_070650_create_tabla_genero extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%genero}}', [
            'id' => $this->smallInteger(6)->unsigned()->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'genero_nombre' => $this->string(45)->notNull()
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%genero}}');
    }

}
