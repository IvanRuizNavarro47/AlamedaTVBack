<?php

namespace App\Controller;

use App\Entity\Canal;
use App\Entity\Rol;
use DateTime;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): JsonResponse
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

        return new JsonResponse(['message' => 'Usuario y canal registrados con éxito'], 201);
    }


}
