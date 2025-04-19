<?php

use yii\db\Migration;

class m250419_162845_create_tabla_perfil extends Migration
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

        $this->createTable('{{%perfil}}', [
            'id' => $this->integer(11)->notNull()->unsigned()->append('PRIMARY KEY AUTO_INCREMENT'),
            'user_id' => $this->integer(11)->notNull()->unsigned(),
            'nombre' => $this->string(60)->notNull(),
            'apellido' => $this->string(60)->notNull(),
            'fecha_nacimiento' => $this->dateTime()->notNull(),
            'genero_id' => $this->smallInteger(6)->notNull()->unsigned(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull()
        ], $tableOptions);

        // Clave foránea para relación 1:1 con usuario (única)
        $this->addForeignKey(
            'fk_perfil_user_id',
            '{{%perfil}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',  // Si se elimina el usuario, se elimina su perfil
            'CASCADE'   // Si se actualiza el id de usuario, se actualiza en perfil
        );

        // Clave foránea para relación 1:N con género
        $this->addForeignKey(
            'fk_perfil_genero_id',
            '{{%perfil}}',
            'genero_id',
            '{{%genero}}',
            'id',
            'RESTRICT',  // No se puede eliminar un género usado en perfiles
            'CASCADE'    // Pero si se actualiza el id, se propaga
        );

        // Índice único para garantizar la relación 1:1 con usuario
        $this->createIndex(
            'idx_perfil_user_id_unique',
            '{{%perfil}}',
            'user_id',
            true  // Esto hace que sea único
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Eliminar claves foráneas primero
        $this->dropForeignKey('fk_perfil_user_id', '{{%perfil}}');
        $this->dropForeignKey('fk_perfil_genero_id', '{{%perfil}}');
        
        // Eliminar índice único
        $this->dropIndex('idx_perfil_user_id_unique', '{{%perfil}}');
        
        $this->dropTable('{{%perfil}}');
    }
}