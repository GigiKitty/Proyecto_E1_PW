<?php
use App\Http\Controllers\PlazosController;
use App\Http\Controllers\RecargosController;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use App\Http\Controllers\FromController; 
use App\Http\Controllers\CountController; 
use App\Http\Controllers\OperationController;

function getAge(int $year): int {
    return 2025 - $year;
}

function calculate(int $num1, string $op, int $num2): float|int|string{
    return match ($op){
        "suma" => $num1 + $num2,
        "resta" => $num1 - $num2,
        "multiplicacion" =>  $num1 * $num2
    };
}

function getTotal(float $amount): float
{

    $iva = 16;
    return $amount + $amount * $iva / 100;
};

Route::get('/', function () {
    return view('welcome');
});
Route::get("/5/{year}", function (int $year): string {
    $age = getAge($year);
    return "Tu edad es " .$age . ".";
});

Route::get("/cal/{num1}/{op}/{mun2}", function(int $num1, string $op, int $num2): string {
    $result = calculate($num1, $op, $num2);
    return "El resultado es: " .$result .".";
});

Route::get("/total/{amount}", function(float $amount): string{
    $total = getTotal($amount);
    return "El total con impuestos es: " .$total. ".";
});

//Ejercicio 1: Limpiador y Validador de Nombres de archivo
function validateFileName(string $name, string $ext): string {
    $validExtensions = ['jpg', 'png', 'gif', 'pdf', 'docx'];
    $cleanName = str_replace(' ', '_', $name);
    if (!in_array($ext, $validExtensions)) {
        return "Error: Extension no valida. Usa una de las siguientes: " . implode(', ', $validExtensions) . ".";
    }
    return $cleanName . "." . $ext;
}
Route::get("/file/{name}/{ext}", function(string $name, string $ext): string {
    $cleanName = validateFileName($name, $ext);
    return "El nombre del archivo limpio es: " .$cleanName;
});
//Ejercicio 2: Calculador de Dias Laborales Futuros (Carbon)
function getFechaExacta(int $days): DateTime {
    $currentDate = new DateTime();
    $daysAdded = 0;
    while ($daysAdded < $days){
        $currentDate->modify('+1 day');
        if($currentDate->format('N') < 6) {
            $daysAdded++;
        }
    }
    return $currentDate;
}
Route::get("/date/{days}", function(int $days): string {
    $currentDate = getFechaExacta($days);
    return "La fecha despues de " . $days . " dias habiles es: " . $currentDate->format('Y-m-d') . ".";
});

//Ejercicio 3: Extraccion de Extracto de Parrafo
function truncateText(string $text, int $maxLength): string{
    if(strlen( $text)<= $maxLength) {
        return $text;
    }
    return substr($text, 0, $maxLength) . '...';
}
Route::get("/paragraph/{text}/{maxLength}", function (string $text, int $maxLength): string {
    $truncatedText = truncateText($text, $maxLength);
    return "El texto truncado es " .$truncatedText;
});


//Ejercicio 4: Verificador de Fin de Mes (Carbon)
function getLastDayOfMonth(int $year, int $month): string {
    $date = Carbon::createFromFormat('Y-m', "$year-$month");
    return $date->format('t');
}
Route::get("/lastday/{year}/{month}", function(int $year, int $month): string{
    $lastDay = getLastDayOfMonth($year, $month);
    return "El ultimo dia del mes es: " .$lastDay;
});

//Ejercicio 5:
function email()
{
    return "Este es un mensaje de correo simple";
}

function notificacion()
{
    return " Este es una notificacion.";
}

function sms()
{
    return "Este es un sms";
}

Route::get("/mensaje/{type}", function (string $type): string {
    $types = [
        'correo' => 'email',
        'notificacion' => 'notificacion',
        'sms' => 'sms',
     ];
    if (array_key_exists($type, $types)){
        return $types[$type]();
    }
    return "Tipo de mensaje no valido, usa 'correo', 'notificacion' o 'sms' ";
});

//Ejercicio 6: 
function nameToUppercase($name)
{
    return strtoupper($name);
}
function nameToLowercase($name)
{
    return strtolower($name);
}
function nameToTitlecase($name): string 
{
    return ucwords(strtolower($name));
}
Route::get("/name/{name}/{format}", function ( string $name, string $format): string{
    $formats = [
        'uppercase' => 'nameToUppercase',
        'lowercase' => 'nameToLowercase',
        'titlecase' => 'nameToTitlecase',
    ];
    if(array_key_exists($format, $formats)){
        return $formats[$format]($name);
    }
    return "Formato no valido, usa 'uppercase', 'lowercase', 'titlecase' ";
});

//Ejercicio 7: Calculadora
function sumar($num1, $num2): string 
{
    return $num1 + $num2;
}
function restar($num1, $num2): string 
{
    return $num1 - $num2;
}
function multiplicar($num1, $num2): string 
{
    return $num1 * $num2;
}
function dividir($num1, $num2): string 
{
    if ($num1 === 0 || $num2 === 0) {
        return "NaN";
    }
    return $num1 / $num2;
}

Route::get("/cal2/{num1}/{num2}/{op}", function (int $num1, int $num2, $op): string 
{
    $operaciones =[
        "sumar" => 'sumar',
        "restar" => 'restar',
        "multiplicar" => 'multiplicar',
        "dividir" => 'dividir',
    ];
    if(array_key_exists($op, $operaciones)){
        return $operaciones[$op]($num1, $num2);
    }
    return "Opcion no valida";
});

//Ejercicio 8
function Semana($date): string 
{
    return $date -> modify('+7 day')-> format('d-m-y');
}
function agregar15dias($date): string
{
    return $date -> modify('+15 day')-> format('d-m-Y');
}

function mes($date): string
{
    return $date -> modify('+1 month')-> format('d-m-Y');
}

Route::get("/addDays/{folio}/{date}/{op}", function (int $folio, string $date, int $op): string {
    $dateObj = DateTime::createFromFormat('d-m-Y', $date);
    if (!$dateObj) {
        return "Error: Fecha no válida. Usa el formato 'DD-MM-YYYY'.";
    }

    $operations = [
        1 => 'Semana',
        2 => 'agregar15dias',
        3 => 'mes',
    ];

    if(array_key_exists($op, $operations)) {
        return $operations[$op]($dateObj);
    }
    return "Operacion no válida. Usa 1 para una semana, 2 para quince días o 3 para un mes.";
});

//Ejercicio 9
function addTaxes($amount, $tax): string
{
    return "El monto " . $amount . " con impuesto se vuelven " . $tax($amount) . ".";
}

Route::get("/importe/{amount}/{tax}", function (float $amount, int $tax): string {
    $small = function (float $total): float {
        return $total * 1.01;
    };
    $medium = function (float $total): float {
        return $total * 1.08;
    };
    $large = function (float $total): float {
        return $total * 1.16;
    };

    return match($tax) {
        1 => addTaxes($amount, $small),
        8 => addTaxes($amount, $medium),
        16 => addTaxes($amount, $large),
        default => "Tipo de impuesto no válido. Usa 1 para pequeño, 2 para mediano o 3 para grande.",
    };
});

//Ejercicio 10
function generarNombreUsuario(array $nombres, string $separador): array
{
    //La variable separador se inyecta en la closure
    $closureUsuario = function (string $nombreCompleto) use ($separador): string {
        //convertir a minusculas
        $limpio = strtolower($nombreCompleto);
        //REEMPLAZAR ESPACIOS POR EL SEPARADOR
        return str_replace(' ', $separador, $limpio);
    };
    return array_map ($closureUsuario, $nombres);
}
Route::get('/nombres-usuario/{sep}', function (string $sep)
{
    $clientes = ['Juan perez', 'Ana Maria Garcia', 'Luis Echeverria'];
    $usuarios = generarNombreUsuario($clientes, $sep);
    return "<p>Separador usado: '{$sep}</p>" .implode('<br>', $usuarios);
});

//
Route::get('/formulario', [FromController::class, 'showForm']); 
Route::get('/guardar', [FromController::class, 'storeText']);

//
Route::get('/session/count', [CountController::class, 'showForm']);
Route::get('/session/count/añadir', [CountController::class, 'añadir']);
Route::get('/session/count/quitar', [CountController::class, 'quitar']);

//
Route::get("/operacion/formulario", [OperationController::class, "showForm"]);
Route::post("/operacion/calcular", [OperationController::class, "calcular"]);
Route::get("/operacion/resultado", [OperationController::class, "showResult"]);

//
Route::get('/plazo/todos', [PlazosController::class, "showTerm"]);
Route::get('/plazo/form', [PlazosController::class, "showTermForm"]);
Route::post('/plazo/form/añadir', [PlazosController::class, "setTerm"]);

Route::get("recargos/agregar-multa/{porcentaje}", [RecargosController::class, "setFine"]);
Route::get("recargos/{tipoOperacion}/{valorOperacion}", [RecargosController::class, "getFine"]);
