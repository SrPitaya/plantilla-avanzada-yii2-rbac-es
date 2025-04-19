<?php

use yii\db\Migration;

class m250419_070156_create_tabla_estado extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%estado}}', [
            'id' => $this->smallInteger(6)->notNull()->append('PRIMARY KEY AUTO_INCREMENT'),
            'estado_nombre' => $this->string(45)->notNull(),
            'estado_valor' => $this->smallInteger(6)->notNull()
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
