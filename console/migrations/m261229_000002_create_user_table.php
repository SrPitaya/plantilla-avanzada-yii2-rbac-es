<?php

use yii\db\Migration;

/**
 * Crea la tabla `{{%user}}` siguiendo el estándar oficial de yii2-app-advanced
 * con `status` nativo (0=Eliminado, 9=Inactivo, 10=Activo) y timestamps UNIX.
 */
class m261229_000002_create_user_table extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'password_reset_token' => $this->string()->unique(),
            'verification_token' => $this->string()->defaultValue(null),
            'email' => $this->string()->notNull()->unique(),
            'status' => $this->smallInteger()->notNull()->defaultValue(9),
            'tipo_usuario_id' => $this->integer()->notNull()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ], $tableOptions);

        $this->createIndex('idx-user-status', '{{%user}}', 'status');
        $this->createIndex('idx-user-tipo_usuario_id', '{{%user}}', 'tipo_usuario_id');

        $this->addForeignKey(
            'fk-user-tipo_usuario_id',
            '{{%user}}',
            'tipo_usuario_id',
            '{{%tipo_usuario}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-user-tipo_usuario_id', '{{%user}}');
        $this->dropTable('{{%user}}');
    }
}
