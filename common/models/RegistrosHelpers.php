<?php

namespace common\models;

use yii;

class RegistrosHelpers
{

    public static function userTiene($modelo_nombre)
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }
    
        $userid = Yii::$app->user->identity->id;
        $modelo_clase = "frontend\\models\\" . ($modelo_nombre);
    
        // Verifica que la clase exista
        if (!class_exists($modelo_clase)) {
            throw new \yii\base\InvalidArgumentException("Modelo '$modelo_clase' no existe");
        }
    
        // Busca el registro usando Active Record (seguro)
        $registro = $modelo_clase::find()->where(['user_id' => $userid])->one();
        return ($registro !== null) ? $registro->id : false;
    }
}

// class RegistrosHelpers
// {

//     public static function userTiene($modelo_nombre)
//     {
//         $conexion = \Yii::$app->db;
//         $userid = Yii::$app->user->identity->id;
//         $sql = "SELECT id FROM $modelo_nombre WHERE user_id=:userid";
//         $comando = $conexion->createCommand($sql);
//         $comando->bindValue(":userid", $userid);
//         $resultado = $comando->queryOne();
//         if ($resultado == null) {
//             return false;
//         } else {
//             return $resultado['id'];
//         }
//     }
// }
