<?php

use yii\db\Migration;

/**
 * Class m250419_064935_create_tabla_rol
 */
class m250419_064935_create_tabla_rol extends Migration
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

        $this->createTable('{{%rol}}', [
            'id' => $this->smallInteger(6)->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'rol_nombre' => $this->string(45)->notNull(),
            'rol_valor' => $this->integer(11)->notNull()
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rol}}');
    }
}
