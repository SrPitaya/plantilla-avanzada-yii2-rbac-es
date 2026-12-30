<?php

use yii\db\Migration;

/**
 * Crea la tabla `{{%perfil}}` con relación 1:1 hacia `{{%user}}` y N:1 hacia `{{%genero}}`.
 */
class m261229_000004_create_perfil_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%perfil}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),
            'nombre' => $this->string(60)->notNull(),
            'apellido' => $this->string(60)->notNull(),
            'fecha_nacimiento' => $this->date()->notNull(),
            'genero_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-perfil-genero_id', '{{%perfil}}', 'genero_id');

        $this->addForeignKey(
            'fk-perfil-user_id',
            '{{%perfil}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-perfil-genero_id',
            '{{%perfil}}',
            'genero_id',
            '{{%genero}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-perfil-user_id', '{{%perfil}}');
        $this->dropForeignKey('fk-perfil-genero_id', '{{%perfil}}');
        $this->dropTable('{{%perfil}}');
    }
}
