<?php

namespace App\Controller;
use App\Entity\User;
use App\Entity\Post;
use App\Entity\Interaction;
use App\Enum\TipoInteraccion;
use App\Form\PostType;
use App\Repository\InteractionRepository;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\Id;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class PostController extends AbstractController
{
    private $en;
    public function __construct(EntityManagerInterface $en)
    {
        $this->en = $en;
    }

    #[Route('/', name: 'app_post')]
    public function index(Request $request, SluggerInterface $slugger, PostRepository $repository): Response
    {
        $post = new Post();

        $busqueda = trim($request->query->get('q', ''));
        if ($busqueda !== '') {
            $posts = $repository->findByTitle($busqueda);
        } else {
            $posts = $repository->findAllPosts();
        }


        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Protección extra: solo permite guardar si hay sesión iniciada
            if (!$this->getUser()) {
                return $this->redirectToRoute('login');
            }

            $file = $form->get('file')->getData();
            $url = str_replace(" ", "-", $form->get('title')->getData());

            if ($file) {
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();
                try {
                    $file->move($this->getParameter('files_directory'), $newFilename);
                } catch (FileException $e) {
                    throw new \Exception('Ups.. ¡Hubo un problema con tu archivo!');
                }

                $post->setFile($newFilename);
            }
            
            $post->setCreationDate(new \DateTime());
            $post->setUser($this->getUser());
            $post->setUrl($url);

            $this->en->persist($post);
            $this->en->flush();

            return $this->redirectToRoute('app_post');
        }

        return $this->render('post/index.html.twig', [
            'form' => $form->createView(),
            'posts' => $posts
        ]);
    }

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

    #[Route('/post/details/{id}', name: 'postDetails')]
    public function postDetails(Post $post)
    {
        $likes = 0;
        $dislikes = 0;
        $comentarios = [];

        foreach ($post->getInteractions() as $interaction) {
            if ($interaction->getType() === TipoInteraccion::LIKE) {
                $likes++;
            } elseif ($interaction->getType() === TipoInteraccion::DISLIKE) {
                $dislikes++;
            } elseif ($interaction->getType() === TipoInteraccion::COMMENT) {
                $comentarios[] = $interaction;
            }
        }

        return $this->render('post/post-details.html.twig', ['post' => $post, 'likes' => $likes, 'dislikes' => $dislikes, 'comentarios' => $comentarios,]);
    }

    #[Route('/post/buscar', name: 'post_buscar', methods: ['GET'])]
    public function buscar(Request $request, PostRepository $postRepository): JsonResponse
    {
        $texto = trim($request->query->get('q', ''));

        if (strlen($texto) < 2) {
            return $this->json([]);
        }

        $posts = $postRepository->findByTitle($texto);

        $resultados = [];
        foreach ($posts as $post) {
            $resultados[] = [
                'id' => $post['id'],
                'title' => $post['title'],
                'url' => $this->generateUrl('postDetails', ['id' => $post['id']]),
            ];
        }

        return $this->json($resultados);
    }

    #[Route('/post/{id}/react/{type}', name: 'app_post_react', requirements: ['type' => 'like|dislike'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function react(Post $post, string $type, InteractionRepository $interactionRepository, EntityManagerInterface $entityManager): Response {
        $user = $this->getUser();
        $newType = TipoInteraccion::from($type);
        $existingReaction = $interactionRepository->findUserReaction($user, $post);

        if ($existingReaction) {
            if ($existingReaction->getType() === $newType) {
                // Si ya lo tocó, lo elimina
                $entityManager->remove($existingReaction);
            } else {
                // Si tenía uno y toca el otro, cambia el tipo
                $existingReaction->setType($newType);
            }
        } else {
            // Si no había reaccionado, crea una nueva interacción
            $interaction = new Interaction();
            $interaction->setUser($user);
            $interaction->setPost($post);
            $interaction->setType($newType);

            $entityManager->persist($interaction);
        }

        $entityManager->flush();
        return $this->redirectToRoute('postDetails', ['id' => $post->getId()]);
    }

    #[Route('/post/{id}/comment', name: 'app_post_comment', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function comment(Post $post, Request $request, EntityManagerInterface $entityManager): Response {

        if (!$this->isCsrfTokenValid('comment' . $post->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $commentText = trim((string) $request->request->get('comment'));
        if (empty($commentText)) {
            $this->addFlash('error', 'El comentario no puede estar vacío.');
            return $this->redirectToRoute('app_post_show', ['id' => $post->getId()]);
        }

        $interaction = new Interaction();
        $interaction->setUser($this->getUser());
        $interaction->setPost($post);
        $interaction->setType(TipoInteraccion::COMMENT);
        $interaction->setComment($commentText);

        $entityManager->persist($interaction);
        $entityManager->flush();

        $this->addFlash('success', 'Comentario publicado.');

        return $this->redirectToRoute('postDetails', ['id' => $post->getId()]);
    }
}