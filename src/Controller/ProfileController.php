<?php

namespace App\Controller;

use App\Entity\Profile;
use App\Form\ProfileType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ProfileRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/profile")
 */
class ProfileController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions ()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_profile_index", methods={"GET"})
     */
    public function index(ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Perfiles")) {
                return $this->render('profile/index.html.twig', [
                    'profiles' => $profileRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }

    }

    /**
     * @Route("/new", name="app_profile_new", methods={"GET", "POST"})
     */
    public function new(Request $request, ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Perfiles Agregar")) {
                $profile = new Profile();
                $form = $this->createForm(ProfileType::class, $profile);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $profileRepository->add($profile, true);

                    return $this->redirectToRoute('app_profile_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('profile/new.html.twig', [
                    'profile' => $profile,
                    'form' => $form,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}", name="app_profile_show", methods={"GET"})
     */
    public function show(Profile $profile): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Perfiles Detalle")) {
                return $this->render('profile/show.html.twig', [
                    'profile' => $profile,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_profile_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Profile $profile, ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Perfiles Editar")) {
                $form = $this->createForm(ProfileType::class, $profile);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $profileRepository->add($profile, true);

                    return $this->redirectToRoute('app_profile_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('profile/edit.html.twig', [
                    'profile' => $profile,
                    'form' => $form,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }


    }

    /**
     * @Route("/{id}", name="app_profile_delete", methods={"POST"})
     */
    public function delete(Request $request, Profile $profile, ProfileRepository $profileRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Perfiles Eliminar", )) {
                if ($profile->getApplications()->count() > 0 || $profile->getUsers()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar el perfil ' . $profile->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                } else {
                    if ($this->isCsrfTokenValid('delete' . $profile->getId(), $request->request->get('_token'))) {
                        $profileRepository->remove($profile, true);
                    }
                }

                return $this->redirectToRoute('app_profile_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
