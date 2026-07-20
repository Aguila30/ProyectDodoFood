<?php

namespace App\Controllers;

use App\Models\RestauranteModel;
use App\Models\PlatilloModel;

class Restaurantes extends BaseController
{
    public function index()
    {
        if (session('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $modelo = new RestauranteModel();
        $session = session(); 
        
        $busqueda = $this->request->getGet('q');
        if (!empty($busqueda)) {
            $modelo->like('nombre_negocio', $busqueda);
        }
        
        $restaurantes = $modelo->findAll();

        date_default_timezone_set('America/Mexico_City');
        $hora_actual = date('H:i:s'); 

        foreach ($restaurantes as &$local) {
            $estado_final = $local['estatus']; 
            
            if ($local['estatus'] === 'abierto' && !empty($local['hora_cierre'])) {
                if ($hora_actual >= $local['hora_cierre']) {
                    $estado_final = 'cerrado';
                }
            }
            $local['estado_real'] = $estado_final;
        }

        $datos = [
            'restaurantes'    => $restaurantes,
            'total_articulos' => $session->get('carrito') ? count($session->get('carrito')) : 0,
            'puede_comprar'   => $session->get('rol') !== 'dueno'
        ];

        return view('locales', $datos);
    }

    public function menu($id_restaurante)
    {
        if (session('rol') === 'dueno') {
            return redirect()->to(base_url('panel_dueno'));
        }

        $modeloRestaurante = new RestauranteModel();
        $modeloPlatillo = new PlatilloModel();
        $session = session(); 

        $datos = [
            'restaurante' => $modeloRestaurante->find($id_restaurante),
            'platillos'   => $modeloPlatillo->where('id_restaurante', $id_restaurante)->findAll(),
            'total_articulos' => $session->get('carrito') ? count($session->get('carrito')) : 0,
            'puede_comprar'   => $session->get('rol') !== 'dueno'
        ];

        return view('menu_local', $datos);
    }

    public function perfil()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new RestauranteModel();
        
        // 🌟 CAMBIO DINÁMICO: Buscamos el local que le pertenece al dueño actual
        $negocio = $modelo->where('id_dueno', session('usuario_id'))->first();
        
        if (!$negocio) return redirect()->to(base_url('login'))->with('error', 'No tienes un local asignado.');
        
        $datos['negocio'] = $negocio; 
        return view('editar_perfil_dueno', $datos);
    }

    public function actualizar_perfil()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new RestauranteModel();
        
        // 🌟 CAMBIO DINÁMICO: Buscamos el local que le pertenece al dueño actual
        $negocio = $modelo->where('id_dueno', session('usuario_id'))->first();
        
        if ($negocio) {
            $data = [
                'nombre_negocio' => $this->request->getPost('nombre_negocio'), 
                'direccion'      => $this->request->getPost('direccion'), 
                'descripcion'    => $this->request->getPost('descripcion'), 
                'hora_apertura'  => $this->request->getPost('hora_apertura') ?: null, 
                'hora_cierre'    => $this->request->getPost('hora_cierre') ?: null, 
                'latitud'        => $this->request->getPost('latitud') ?: null,
                'longitud'       => $this->request->getPost('longitud') ?: null
            ];

            $archivoImagen = $this->request->getFile('imagen');
            if ($archivoImagen && $archivoImagen->isValid() && !$archivoImagen->hasMoved()) {
                $nombreImagen = $archivoImagen->getRandomName();
                $archivoImagen->move('img/restaurantes', $nombreImagen);
                $data['imagen_url'] = $nombreImagen;
            }

            // Actualizamos usando el ID real del restaurante
            $modelo->update($negocio['id_restaurante'], $data); 
            return redirect()->back()->with('success', '¡La información y foto de tu negocio han sido actualizadas!');
        }
        
        return redirect()->back()->with('error', 'No se encontró tu negocio.');
    }

    public function toggle_estatus()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));
        $modelo = new RestauranteModel();
        
        // 🌟 CAMBIO DINÁMICO: Buscamos el local que le pertenece al dueño actual
        $negocio = $modelo->where('id_dueno', session('usuario_id'))->first();
        
        if ($negocio) {
            $nuevo_estado = ($negocio['estatus'] === 'abierto') ? 'cerrado' : 'abierto';
            $modelo->update($negocio['id_restaurante'], ['estatus' => $nuevo_estado]);
            return redirect()->back()->with('success', 'El estado de tu local ha cambiado a: ' . strtoupper($nuevo_estado));
        }
        
        return redirect()->back()->with('error', 'No se encontró tu negocio.');
    }          

    // ==========================================
    // MERCADO PAGO MARKETPLACE (OAUTH)
    // ==========================================
    
    public function vincular_mp()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));

        $app_id = '1453561575379575'; 
        
        // 🌟 CAMBIO: URL dinámica de retorno sin usar Ngrok
        $redirect_uri = base_url('dueno/callback_mp');
        $redirect_uri_codificada = urlencode($redirect_uri);

        $url = "https://auth.mercadopago.com/authorization?client_id={$app_id}&response_type=code&platform_id=mp&state=dodofood&redirect_uri={$redirect_uri_codificada}";

        return redirect()->to($url);
    }

    public function callback_mp()
    {
        if (session('rol') !== 'dueno') return redirect()->to(base_url('login'));

        $code = $this->request->getGet('code');

        if (empty($code)) {
            return redirect()->to(base_url('panel_dueno'))->with('error', 'No se autorizó la vinculación con Mercado Pago.');
        }

        $client_id = '1453561575379575';
        $client_secret = 'pxASqLPtHE'; // Asegúrate de que esto se actualice si cambias de cuenta
        
        // 🌟 CAMBIO: URL dinámica de retorno sin usar Ngrok
        $redirect_uri = base_url('dueno/callback_mp');

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->post('https://api.mercadopago.com/oauth/token', [
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Accept' => 'application/json'
                ],
                'form_params' => [
                    'client_secret' => $client_secret,
                    'client_id'     => $client_id,
                    'grant_type'    => 'authorization_code',
                    'code'          => $code,
                    'redirect_uri'  => $redirect_uri
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            if (isset($data['access_token'])) {
                $db = \Config\Database::connect();
                $db->table('usuarios')->where('id_usuario', session('usuario_id'))->update([
                    'mp_access_token' => $data['access_token'],
                    'mp_public_key'   => $data['public_key'] ?? null
                ]);

                return redirect()->to(base_url('panel_dueno'))->with('success', '¡Cuenta de Mercado Pago vinculada exitosamente! El candado ha desaparecido y ya puedes abrir tu local.');
            }

        } catch (\Exception $e) {
            return redirect()->to(base_url('panel_dueno'))->with('error', 'Error de conexión con Mercado Pago: ' . $e->getMessage());
        }

        return redirect()->to(base_url('panel_dueno'))->with('error', 'No se pudo obtener el token de cobro.');
    }
}