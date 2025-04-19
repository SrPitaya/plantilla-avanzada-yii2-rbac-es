<?php

use yii\db\Migration;

class m250419_085637_create_tabla_perfil extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%perfil}}', [
            'id' => $this->integer(11)->notNull()->unsigned()->append('PRIMARY KEY AUTO_INCREMENT'),
            'user_id' => $this->integer(11)->notNull()->unsigned(),
            'nombre' => $this->string(60)->notNull(),
            'apellido' => $this->string(60)->notNull(),
            'fecha_nacimiento' => $this->dateTime()->notNull(),
            'genero_id' => $this->smallInteger(6)->notNull()->unsigned(),
            'created_at' => $this->dateTime()->notNull(),
            'updated_at' => $this->dateTime()->notNull()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%perfil}}');
    }
}
