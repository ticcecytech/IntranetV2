<?php

namespace App\Controller;

use App\Entity\Application;
use App\Form\ApplicationType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ApplicationRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/application")
 */
class ApplicationController extends AbstractController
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
     * @Route("/", name="app_application_index", methods={"GET"})
     */
    public function index(ApplicationRepository $applicationRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Aplicaciones")) {
                return $this->render('application/index.html.twig', [
                    'applications' => $applicationRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_application_new", methods={"GET", "POST"})
     */
    public function new(Request $request, ApplicationRepository $applicationRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Aplicaciones Agregar")) {
                $application = new Application();
                $form = $this->createForm(ApplicationType::class, $application);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($applicationRepository->findOneBy(['Name' => $application->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar la aplicación ' . $application->getName() . ' debido a que ya se ha registrado anteriormente.');
                    } else {
                        $applicationRepository->add($application, true);
                        return $this->redirectToRoute('app_application_index', [], Response::HTTP_SEE_OTHER);
                    }
                }

                return $this->renderForm('application/new.html.twig', [
                    'application' => $application,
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
     * @Route("/{id}", name="app_application_show", methods={"GET"})
     */
    public function show(Application $application): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Aplicaciones Detalle")) {
                return $this->render('application/show.html.twig', [
                    'application' => $application,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_application_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Application $application, ApplicationRepository $applicationRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Aplicaciones Editar")) {
                $form = $this->createForm(ApplicationType::class, $application);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $applicationRepository->add($application, true);

                    return $this->redirectToRoute('app_application_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('application/edit.html.twig', [
                    'application' => $application,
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
     * @Route("/{id}", name="app_application_delete", methods={"POST"})
     */
    public function delete(Request $request, Application $application, ApplicationRepository $applicationRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Aplicaciones Eliminar")) {
                if (!is_null($application->getModule()) || $application->getProfiles()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar la aplicación ' . $application->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                } else {
                    if ($this->isCsrfTokenValid('delete' . $application->getId(), $request->request->get('_token'))) {
                        $applicationRepository->remove($application, true);
                    }
                }
                return $this->redirectToRoute('app_application_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
