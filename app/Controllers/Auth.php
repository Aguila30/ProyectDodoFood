<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }
    
    public function registro()
    {
        return view('registro');
    }

    public function recuperar_password()
    {
        return view('recuperar_password');
    }

    public function procesar_recuperacion()
    {
        $userModel = new UserModel();
        $correo = $this->request->getPost('correo');
        
        // SEGURIDAD: Encriptamos la nueva contraseña en SHA-256 antes de guardarla
        $nueva_password = hash('sha256', $this->request->getPost('password'));

        $usuario = $userModel->where('correo', $correo)->first();

        if ($usuario) {
            $userModel->update($usuario['id_usuario'], ['password' => $nueva_password]);
            return redirect()->to(base_url('login'))->with('success', 'Tu contraseña ha sido actualizada exitosamente. Ya puedes iniciar sesión.');
        } else {
            return redirect()->back()->with('error', 'No encontramos ninguna cuenta con ese correo electrónico.');
        }
    }

    public function enviar_recuperacion()
    {
        $correo = $this->request->getPost('correo');
        $db = \Config\Database::connect();
        
        $usuario = $db->table('usuarios')->where('correo', $correo)->get()->getRowArray();

        $mensaje_exito = 'Si el correo está registrado, en breve recibirás un enlace para recuperar tu contraseña.';

        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            
            date_default_timezone_set('America/Mexico_City');
            $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $db->table('usuarios')->where('id_usuario', $usuario['id_usuario'])->update([
                'reset_token'   => $token,
                'reset_expires' => $expira
            ]);

            $email = \Config\Services::email();
            $email->setFrom('dodofooddeliveryfast@gmail.com', 'Equipo DodoFood');
            $email->setTo($correo);
            $email->setSubject('Recuperación de Contraseña - DodoFood');
            
            $enlace = base_url('auth/restablecer/' . $token);
            
            $html = "
                <div style='font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto;'>
                    <h2 style='color: #C1121F;'>Recuperación de cuenta</h2>
                    <p>Hola <strong>{$usuario['nombre']}</strong>,</p>
                    <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta en DodoFood.</p>
                    <p>Haz clic en el siguiente botón para crear una nueva (este enlace expira en 1 hora):</p>
                    <a href='{$enlace}' style='display: inline-block; padding: 12px 25px; background-color: #F77F00; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 20px 0;'>Restablecer Contraseña</a>
                    <p style='font-size: 12px; color: #777;'>Si no solicitaste este cambio, puedes ignorar este correo de forma segura.</p>
                </div>
            ";

            $email->setMessage($html);
            if ($email->send()) {
                // Éxito
            } else {
                echo $email->printDebugger(['headers']);
                exit; 
            }
        }

        return redirect()->back()->with('success', $mensaje_exito);
    }

    public function restablecer($token = null)
    {
        if (!$token) return redirect()->to(base_url('login'));

        $db = \Config\Database::connect();
        
        date_default_timezone_set('America/Mexico_City');
        $ahora = date('Y-m-d H:i:s');
        
        $usuario = $db->table('usuarios')
                      ->where('reset_token', $token)
                      ->where('reset_expires >=', $ahora)
                      ->get()->getRowArray();

        if (!$usuario) {
            return redirect()->to(base_url('login'))->with('error', 'El enlace de recuperación es inválido o ha expirado. Por favor, solicita uno nuevo.');
        }

        return view('restablecer_contrasena', ['token' => $token]);
    }

    public function guardar_nueva_contrasena()
    {
        $token = $this->request->getPost('token');
        
        // SEGURIDAD: Encriptamos la nueva contraseña en SHA-256
        $password = hash('sha256', $this->request->getPost('password'));
        
        $db = \Config\Database::connect();
        
        date_default_timezone_set('America/Mexico_City');
        $ahora = date('Y-m-d H:i:s');
        
        $usuario = $db->table('usuarios')
                      ->where('reset_token', $token)
                      ->where('reset_expires >=', $ahora)
                      ->get()->getRowArray();

        if ($usuario) {
            $db->table('usuarios')->where('id_usuario', $usuario['id_usuario'])->update([
                'password'      => $password,
                'reset_token'   => null, 
                'reset_expires' => null
            ]);

            return redirect()->to(base_url('login'))->with('success', '¡Tu contraseña ha sido actualizada con éxito! Ya puedes iniciar sesión.');
        }

        return redirect()->to(base_url('login'))->with('error', 'Hubo un problema al actualizar tu contraseña.');
    }

    public function registrar()
    {
        $userModel = new UserModel();
        
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'correo'   => $this->request->getPost('correo'),
            
            // SEGURIDAD: Encriptamos en SHA-256 desde el primer momento
            'password' => hash('sha256', $this->request->getPost('password')),
            
            'rol'      => 'cliente',
            'telefono' => $this->request->getPost('telefono') ?: null
        ];

        if ($userModel->where('correo', $data['correo'])->first()) {
            return redirect()->back()->with('error', 'Este correo ya está registrado.');
        }

        $userModel->insert($data);

        return redirect()->to(base_url('login'))->with('success', '¡Cuenta creada con éxito!');
    }

    public function entrar()
    {
        $session = session();
        $correo = $this->request->getPost('correo');
        
        // SEGURIDAD: Transformamos la contraseña ingresada a SHA-256 para poder compararla
        $password_ingresada = hash('sha256', $this->request->getPost('password'));

        $userModel = new UserModel();
        $usuario = $userModel->where('correo', $correo)->first();

        // 1. Verificación de credenciales (Compara el hash generado contra el hash guardado)
        if ($usuario && $password_ingresada === $usuario['password']) {
            
            // 2. Guardamos la sesión
            $session->set([
                'usuario_id' => $usuario['id_usuario'],
                'nombre'     => $usuario['nombre'],
                'rol'        => $usuario['rol'],
                'isLoggedIn' => true
            ]);

            // 3. REDIRECCIÓN POR ROLES
            if ($usuario['rol'] == 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } 
            
            if ($usuario['rol'] == 'dueno') {
                return redirect()->to(base_url('panel_dueno'));
            } 
            
            return redirect()->to(base_url('locales'));
            
        } else {
            return redirect()->back()->with('error', 'Credenciales incorrectas');
        }
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}