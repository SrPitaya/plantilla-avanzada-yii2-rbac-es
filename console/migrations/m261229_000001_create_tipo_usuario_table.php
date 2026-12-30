<?php

use yii\db\Migration;

/**
 * Crea la tabla catálogo `{{%tipo_usuario}}` (plan o membresía del usuario).
 */
class m261229_000001_create_tipo_usuario_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%tipo_usuario}}', [
            'id' => $this->primaryKey(),
            'codigo' => $this->string(32)->notNull()->unique(),
            'nombre' => $this->string(45)->notNull()->unique(),
        ], $tableOptions);

        $this->batchInsert('{{%tipo_usuario}}', ['codigo', 'nombre'], [
            ['gratuito', 'Gratuito'],
            ['pago', 'Pago'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%tipo_usuario}}');
    }
}
