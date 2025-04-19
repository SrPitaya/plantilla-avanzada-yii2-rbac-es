<?php

use yii\db\Migration;

class m250419_155501_create_tabla_estado extends Migration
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

        $this->createTable('{{%estado}}', [
            'id' => $this->smallInteger(6)->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'estado_nombre' => $this->string(45)->notNull(),
            'estado_valor' => $this->smallInteger(6)->notNull()
        ], $tableOptions);

        $this->insert('{{%estado}}', [
            'estado_nombre' => 'Activo',
            'estado_valor' => 10,
        ]);

        $this->insert('{{%estado}}', [
            'estado_nombre' => 'Pendiente',
            'estado_valor' => 5,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%estado}}');
    }
}
