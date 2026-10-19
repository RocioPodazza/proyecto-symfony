<?php

namespace App\Controller;
use App\Entity\User;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Id;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    private $en;
    public function __construct(EntityManagerInterface $en)
    {
        $this->en = $en;
    }

    #[Route('/post/{id}', name: 'app_post')]
    public function index($id): Response
    {
        $post = $this->en->getRepository(Post::class)->find($id);
        $custom_post = $this->en->getRepository(Post::class)->findPost($id);
        return $this->render('post/index.html.twig', [
            'post' => $post,
            'custom_post' => $custom_post
        ]);
    }
    
    /*
    #[Route('/post/insert', name: 'insert_post')]
    public function insertPost() {
        $post = new Post();
        $user = $this->en->getRepository(User::class)->find(1);
        $post->setTitle("Primer post insertado")
            ->setDescription("Este es el primer post insertado desde Symfony y no la base de datos")
            ->setCreationDate(new \DateTime())
            ->setUrl("url.ejemplo")
            ->set
    }
    */
    
    //Agrego un usuario
    #[Route('/test/user', name: 'app_test_user')]
    public function createTestUser(
        EntityManagerInterface $entityManager, 
        UserPasswordHasherInterface $passwordHasher
        ): Response {
        
        //Creo el usuario
        $user = new User();
        
        $user->setEmail('juan@correo.com');
        $user->setDescription('Desarrollador web entusiasta de Symfony y SQLite.');
        $user->setPhoto('juan_perfil.jpg');
        $user->setRoles(['ROLE_USER']);

        //Cifro la contraseña
        $hashedPassword = $passwordHasher->hashPassword($user, '123');
        $user->setPassword($hashedPassword);

        //Guarda los datos        
        $entityManager->persist($user);
        $entityManager->flush();

        return new Response('¡Usuario insertado con éxito! Ve a DBeaver y refresca la tabla.');
    }
}
