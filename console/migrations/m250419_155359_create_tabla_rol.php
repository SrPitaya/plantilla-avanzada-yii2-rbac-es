<?php

use yii\db\Migration;

class m250419_155359_create_tabla_rol extends Migration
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

        $this->insert('{{%rol}}', [
            'rol_nombre' => 'Usuario',
            'rol_valor' => 10,
        ]);

        $this->insert('{{%rol}}', [
            'rol_nombre' => 'Administrador',
            'rol_valor' => 20,
        ]);
        
        $this->insert('{{%rol}}', [
            'rol_nombre' => 'SuperUsuario',
            'rol_valor' => 30,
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
