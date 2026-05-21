<?php

namespace App\Controller;

use App\Entity\Newspaper;
use App\Entity\NewspaperImages;
use App\Form\NewspaperType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\NewspaperImagesRepository;
use App\Repository\NewspaperRepository;
use App\Services\ConvertImageToBase64;
use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;



/**
 * @Route("/intranet/newspaper")
 */
class NewspaperController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;
    private $entityManager;
    private $imageToBase64;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile, EntityManagerInterface $entityManager, ConvertImageToBase64 $imageToBase64)
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->entityManager = $entityManager;
        $this->imageToBase64 = $imageToBase64;
    }

    public function setPermissions ()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/", name="app_newspaper_index", methods={"GET"})
     */
    public function index(NewspaperRepository $newspaperRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias", $this->applicationsAvailable)) {
                return $this->render('newspaper/index.html.twig', [
                    'newspapers' => $newspaperRepository->findAll(),
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }

    }

    /**
     * @Route("/new", name="app_newspaper_new", methods={"GET", "POST"})
     * @throws Exception
     */
    public function new(Request $request, NewspaperRepository $newspaperRepository)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias Agregar", $this->applicationsAvailable)) {
                $newspaper = new Newspaper();

                if ($request->isMethod("POST")) {
                    if (is_object($newspaperRepository->findOneBy(['Title' => $request->request->get('title')]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar la publicación ' . $newspaper->getTitle() . ' debido a que ya se ha registrado anteriormente (el mismo titulo).');
                    } else {
                        $newspaper->setTitle($request->request->get('title') ? $request->request->get('title') : null);
                        $newspaper->setType($request->request->get('type') ? $request->request->get('type') : null);
                        $newspaper->setMainImage(json_decode($request->request->get('mainImage')));
                        $newspaper->setLabels($request->request->get('label') ? $request->request->get('label') : null);
                        $newspaper->setActive($request->request->get('active') === "true");
                        $newspaper->setMain($request->request->get('banner') === "true");
                        $expiration = $request->request->get('expiration') === "true";
                        $newspaper->setExpiration($expiration);
                        $newspaper->setExpirationStartDate($expiration ? new DateTime($request->request->get('startDate')) : null);
                        $newspaper->setExpirationEndDate($expiration ? new DateTime($request->request->get('endDate')) : null);
                        $newspaper->setContent($request->request->get('content') ? $request->request->get('content') : null);
                        $newspaper->setRegisterDate(new DateTime("now", new DateTimeZone("America/Chihuahua")));
                        $newspaper->setUser($this->getUser());
                        $images = $request->request->get('images') ? json_decode($request->request->get('images')) : null;


                        $newspaperRepository->add($newspaper, true);
                        if (is_array($images)) {
                            foreach ($images as $image) {
                                $newspaperImages = new NewspaperImages();
                                $newspaperImages->setName($image->name);
                                $newspaperImages->setDocumentBase64($image->image);
                                $newspaperImages->setPostDate(new DateTime("now", new DateTimeZone("America/Chihuahua")));
                                $newspaperImages->setActive(1);
                                $newspaperImages->setNewspaper($this->entityManager->getRepository(Newspaper::class)->findOneBy(['id' => $newspaper->getId()]));
                                $this->entityManager->getRepository(NewspaperImages::class)->add($newspaperImages, true);
                            }
                        }
                        $this->addFlash('flash_success', 'Se ha agregado la publicación satisfacotriamente.');
                        return new JsonResponse(array('result' => 'Ok'), 200);
                    }

                }

                return $this->renderForm('newspaper/new.html.twig', [
                    'newspaper' => $newspaper,
                    'edit' => false,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            $this->addFlash('flash_error', 'Ha ocurrido un error ' . $e->getMessage());
            return new JsonResponse(array('error' => $e->getMessage()), 500);
            //return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }

    }

    /**
     * @Route("/{id}/add/and/drop/photografies", name="app_newspaper_add_and_drop_photografies", methods={"GET", "POST", "DELETE"})
     */
    public function editPhotografies(Request $request, Newspaper $newspaper, NewspaperImagesRepository $newspaperImagesRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias Editar", $this->applicationsAvailable)) {
                if ($request->isMethod("POST")) {
                    $newspaperImages = new NewspaperImages();
                    $newspaperImages->setName($request->request->get("nameImage"));
                    $newspaperImages->setDocumentBase64(json_decode($request->request->get("mainImage")));
                    $newspaperImages->setPostDate(new DateTime("now", new DateTimeZone("America/Chihuahua")));
                    $newspaperImages->setActive(1);
                    $newspaperImages->setNewspaper($newspaper);
                    $newspaperImagesRepository->add($newspaperImages, true);

                    return new JsonResponse(array('result' => 'Ok'), 200);
                } elseif ($request->isMethod("DELETE")) {
                    $nws = $newspaperImagesRepository->findOneBy(["id" => $request->request->get("imageId")]);
                    $newspaperImagesRepository->remove($nws, true);

                    return new JsonResponse(array('result' => 'Ok'), 200);
                }

                return $this->render('newspaper/show.html.twig', [
                    'newspaper' => $newspaper,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_newspaper_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Newspaper $newspaper, NewspaperRepository $newspaperRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias Editar", $this->applicationsAvailable)) {
                $form = $this->createForm(NewspaperType::class, $newspaper);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $file = $form->get('MainImage')->getData();
                    if ($file) {
                        $newspaper->setMainImage($this->imageToBase64->convertImage($file->getPathname()));
                    }
                    if ($form->get("Expiration")->getData()) {
                        $newspaper->setExpirationStartDate(null);
                        $newspaper->setExpirationEndDate(null);
                    }
                    $newspaper->setUser($this->getUser());
                    $newspaper->setContent($request->request->get('div_editor1') ? $request->request->get('div_editor1') : null);
                    $newspaperRepository->add($newspaper, true);

                    return $this->redirectToRoute('app_newspaper_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('newspaper/edit.html.twig', [
                    'newspaper' => $newspaper,
                    'form' => $form,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}", name="app_newspaper_delete", methods={"POST"})
     */
    public function delete(Request $request, Newspaper $newspaper, NewspaperRepository $newspaperRepository, NewspaperImagesRepository $newspaperImagesRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias Eliminar", $this->applicationsAvailable)) {
                $images = $newspaperImagesRepository->findBy(['Newspaper' => $newspaper->getId()]);

                foreach ($images as $image) {
                    $newspaperImagesRepository->remove($image, true);
                }

                if ($this->isCsrfTokenValid('delete' . $newspaper->getId(), $request->request->get('_token'))) {
                    $newspaperRepository->remove($newspaper, true);
                }
                $this->addFlash('flash_delete_success', 'Se ha eliminado la publicación ' . $newspaper->getTitle() . ' satisfactoriamente.');

                return $this->redirectToRoute('app_newspaper_index', [], Response::HTTP_SEE_OTHER);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/add/images", name="app_newspaper_add_images")
     */
    public function addImages(Request $request)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Noticias Agregar", $this->applicationsAvailable)) {
                $result = [];
                foreach ($request->files->get('file') as $file) { //call the service
                    $type = pathinfo($file, PATHINFO_EXTENSION);
                    $data = file_get_contents($file);
                    $imageBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    $result[] = [
                        'name' => $file->getClientOriginalName(),
                        'image' => $imageBase64
                    ];
                }
                return new JsonResponse($result);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }
}
