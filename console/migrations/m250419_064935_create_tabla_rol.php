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
        $this->createTable('{{%rol}}', [
            'id' => $this->smallInteger(6)->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'rol_nombre' => $this->string(45)->notNull(),
            'rol_valor' => $this->integer(11)->notNull()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rol}}');
    }
}
