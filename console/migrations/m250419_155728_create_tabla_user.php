<?php

use yii\db\Migration;

class m250419_155728_create_tabla_user extends Migration
{
    public function up()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%user}}', [
            'id' => $this->integer(11)->unsigned()->notNull()->append('AUTO_INCREMENT PRIMARY KEY'),
            'username' => $this->string(255)->notNull()->unique(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string(255)->notNull(),
            'password_reset_token' => $this->string(255)->unique(),
            'email' => $this->string(255)->notNull()->unique(),
            'rol_id' => $this->smallInteger(6)->notNull()->defaultValue(1),
            'estado_id' => $this->smallInteger(6)->notNull()->defaultValue(1),
            'tipo_usuario_id' => $this->smallInteger(6)->notNull()->defaultValue(1),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull(),
        ], $tableOptions);

        $this->addForeignKey(
            'fk_user_rol_id',  // Cambiado a solo guiones bajos
            '{{%user}}',
            'rol_id',
            '{{%rol}}',
            'id',
            'NO ACTION',
            'NO ACTION'
        );

        $this->addForeignKey(
            'fk_user_estado_id',  // Cambiado a solo guiones bajos
            '{{%user}}',
            'estado_id',
            '{{%estado}}',
            'id',
            'NO ACTION',
            'NO ACTION'
        );

        $this->addForeignKey(
            'fk_user_tipo_usuario_id',  // Cambiado a solo guiones bajos
            '{{%user}}',
            'tipo_usuario_id',
            '{{%tipo_usuario}}',
            'id',
            'NO ACTION',
            'NO ACTION'
        );
    }

    public function down()
    {
        // Eliminar claves foráneas primero (actualizado a solo guiones bajos)
        $this->dropForeignKey('fk_user_rol_id', '{{%user}}');
        $this->dropForeignKey('fk_user_estado_id', '{{%user}}');
        $this->dropForeignKey('fk_user_tipo_usuario_id', '{{%user}}');

        $this->dropTable('{{%user}}');
    }
}
