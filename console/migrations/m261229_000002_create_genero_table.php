<?php

use yii\db\Migration;

/**
 * Crea la tabla catálogo `{{%genero}}`.
 */
class m261229_000002_create_genero_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%genero}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string(45)->notNull()->unique(),
        ], $tableOptions);

        $this->batchInsert('{{%genero}}', ['nombre'], [
            ['Masculino'],
            ['Femenino'],
            ['No binario'],
            ['Prefiero no decirlo'],
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%genero}}');
    }
}
