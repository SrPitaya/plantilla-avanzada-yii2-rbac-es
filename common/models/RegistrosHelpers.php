<?php

namespace common\models;

use yii;

class RegistrosHelpers
{
    public static function userTiene($modelo_nombre)
    {
        $userid = Yii::$app->user->identity->id;

        if (!class_exists($modelo_nombre)) {
            throw new \Exception("Modelo '$modelo_nombre' no encontrado.");
        }

        $modelo = $modelo_nombre::find()
            ->where(['user_id' => $userid])
            ->one();

        return $modelo ? $modelo->id : false;
    }
}
    // public static function userTiene($modelo_nombre)
    // {
    //     $conexion = \Yii::$app->db;
    //     $userid = Yii::$app->user->identity->id;
    //     $sql = "SELECT id FROM $modelo_nombre WHERE user_id=:userid";
    //     $comando = $conexion->createCommand($sql);
    //     $comando->bindValue(":userid", $userid);
    //     $resultado = $comando->queryOne();
    //     if ($resultado == null) {
    //         return false;
    //     } else {
    //         return $resultado['id'];
    //     }
    // }
