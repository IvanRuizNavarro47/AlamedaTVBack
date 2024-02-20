<?php

namespace App\Controller;

use App\Entity\Canal;
use App\Entity\Rol;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Usuario;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/api/auth')]
class AuthController extends AbstractController
{
    #[Route('/register', name: "registrar_usuario", methods: ["POST"])]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, MailerInterface $mailer, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        // Crear un nuevo usuario
        $user = new Usuario();

        $usernameExists = $entityManager->getRepository(Usuario::class)->usernameExists($data['canal']['usuario']['username']);
        $emailExists = $entityManager->getRepository(Usuario::class)->emailExists($data['canal']['usuario']['email']);

        if($usernameExists > 0){
            return new JsonResponse(['message' => 'El username ya existe'], 301);
        }else{
            $user->setUsername($data['canal']['usuario']['username']);
        }

        if($emailExists > 0){
            return new JsonResponse(['message' => 'El email ya existe'], 301);
        }else{
            $user->setEmail($data['canal']['usuario']['email']);
        }

        $user->setPassword($passwordHasher->hashPassword($user, $data['canal']['usuario']['password']));
        $user->setFechaNacimiento($data['canal']['usuario']['fechaNacimiento']);
        $user->setNombre($data['canal']['usuario']['nombre']);
        $user->setApellidos($data['canal']['usuario']['apellidos']);
        $user->setVerificado(false);

        // Obtener el nombre del rol
        $rolNombre = $data['canal']['usuario']['rol'];

        // Buscar la instancia de Rol por su nombre
        $rol = $entityManager->getRepository(Rol::class)->findOneBy(['nombre' => $rolNombre]);

        if ($rol) {
            $user->setRol($rol);
        } else {
            // Manejar el caso en el que no se encuentra el rol con el nombre proporcionado.
            // Puedes lanzar una excepción, devolver un error, etc.
            return new JsonResponse(['error' => 'Rol no encontrado'], 400);
        }

        // Ahora que el usuario ha sido persistido y tiene un ID asignado, podemos crear el canal
        $canal = new Canal();
        $canal->setDescripcion($data['canal']['descripcion']);
        $canal->setUrlImagen($data['canal']['url_imagen']);
        $fechaActualString = (new DateTime())->format('d/m/Y');
        $canal->setFechaCreacion($fechaActualString);

        // Establecer el usuario en el canal
        $user->setCanal($canal);
        $canal->setUsuario($user);

        // Persistir ambos
        $entityManager->persist($user);
        $entityManager->persist($canal);
        $entityManager->flush();

        $url = 'http://localhost:4200/verificarCuenta';

        // Envía el correo electrónico con el enlace de restablecimiento de contraseña
        $email = (new Email())
            ->from('alamedatv01@email.com')
            ->to($user->getEmail())
            ->subject('Verifique su cuenta')
            ->html('<p>Hola, sigue este enlace para verificar su cuenta de AlamedaTV: <a href="' . $url . '">Verificar cuenta.</a></p>');

        $mailer->send($email);

        return new JsonResponse(['message' => 'Se ha registrado su cuenta con éxito, verifique la cuenta en su email.'], 201);
    }

    #[Route('/recContrasena', name: "recuperar_contrasena", methods: ["POST"])]
    public function recContrasena(Request $request, EntityManagerInterface $entityManager, MailerInterface $mailer, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Buscar el usuario por su nombre de usuario
        $usuario = $entityManager->getRepository(Usuario::class)->findOneBy(['username' => $data['username']]);

        if ($usuario !== null && $usuario->getFechaNacimiento() == $data['fechaNacimiento'] && $usuario->getEmail() == $data['email']) {
            // Generar un token único para restablecer la contraseña
            $token = bin2hex(random_bytes(32)); // Genera un token aleatorio de 64 caracteres

            // Almacena el token en la entidad del usuario
            $usuario->setResetToken($token);
            $entityManager->flush();
            $tokenUrl = 'http://localhost:4200/cambiarPassword/' . $token;

            // Envía el correo electrónico con el enlace de restablecimiento de contraseña
            $email = (new Email())
                ->from('alamedatv01@email.com')
                ->to($usuario->getEmail())
                ->subject('Recuperación de contraseña')
                ->html('<p>Hola, sigue este enlace para restablecer tu contraseña: <a href="' . $tokenUrl . '">Restablecer contraseña</a></p>');

            $mailer->send($email);
        } else {
            return new JsonResponse(['error' => 'Los datos no son correctos o no concuerdan con una cuenta existente.'], 400);
        }

        return new JsonResponse(['message' => 'Se ha enviado un correo electrónico con las instrucciones para restablecer la contraseña.', 'token' => $token], 201);
    }

    #[Route('/cambiarContrasena', name: 'change_password', methods: ['POST'])]
    public function changePassword(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        // Obtener los datos de la solicitud
        $data = json_decode($request->getContent(), true);

        $usuario = $entityManager->getRepository(Usuario::class)->findOneBy(['username' => $data['username']]);
        $newPassword = $data['password'];

        // Hashear y actualizar la nueva contraseña del usuario
        $usuario->setPassword($passwordHasher->hashPassword($usuario, $newPassword));

        // Guardar los cambios en la base de datos
        $entityManager->persist($usuario);
        $entityManager->flush();

        // Respuesta exitosa
        return new JsonResponse(['message' => 'Contraseña cambiada exitosamente.'], 200);
    }

    #[Route('/verificarCuenta', name: 'verificarCuenta', methods: ['POST'])]
    public function verificarCuenta(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        // Obtener los datos de la solicitud
        $data = json_decode($request->getContent(), true);

        $usuario = $entityManager->getRepository(Usuario::class)->findOneBy(['username' => $data['username']]);

        if($usuario != null){
            $usuario->setVerificado(true);

            // Guardar los cambios en la base de datos
            $entityManager->persist($usuario);
            $entityManager->flush();

            // Respuesta exitosa
            return new JsonResponse(['message' => 'Su cuenta se ha verificado con éxito.'], 200);
        }else{
            return new JsonResponse(['message' => 'Usuario incorrecto.'], 404);
        }

    }
}
