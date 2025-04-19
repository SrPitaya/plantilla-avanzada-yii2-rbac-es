<?php

use yii\db\Migration;

class m250419_070540_create_tabla_tipo_usuario extends Migration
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

        $this->createTable('{{%tipo_usuario}}', [
            'id' => $this->smallInteger(6)->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'tipo_usuario_nombre' => $this->string(45)->notNull(),
            'tipo_usuario_valor' => $this->integer(11)->notNull(),
        ], $tableOptions);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tipo_usuario}}');
    }

}
