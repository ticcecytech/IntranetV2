<?php

namespace App\Controller;

use App\Entity\School;
use App\Form\SchoolType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\SchoolRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/school")
 */
class SchoolController extends AbstractController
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
     * @Route("/", name="app_school_index", methods={"GET"})
     */
    public function index(SchoolRepository $schoolRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Planteles")) {
                return $this->render('school/index.html.twig', [
                    'schools' => $schoolRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_school_new", methods={"GET", "POST"})
     */
    public function new(Request $request, SchoolRepository $schoolRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Planteles Agregar")) {
                $school = new School();
                $form = $this->createForm(SchoolType::class, $school);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $schoolRepository->add($school, true);

                    return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('school/new.html.twig', [
                    'school' => $school,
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
     * @Route("/{id}", name="app_school_show", methods={"GET"})
     */
    public function show(School $school): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Planteles Detalle")) {
                return $this->render('school/show.html.twig', [
                    'school' => $school,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_school_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, School $school, SchoolRepository $schoolRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Planteles Editar")) {
                $form = $this->createForm(SchoolType::class, $school);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $schoolRepository->add($school, true);

                    return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('school/edit.html.twig', [
                    'school' => $school,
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
     * @Route("/{id}", name="app_school_delete", methods={"POST"})
     */
    public function delete(Request $request, School $school, SchoolRepository $schoolRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Planteles Eliminar")) {
                if ($school->getEmployees()->count() > 0 || is_object($school->getEmployeeDirector())) {
                    $this->addFlash('relation_exists', 'No se puede eliminar el plantel ' . $school->getName() . ' debido a que tiene una relación con uno o varios empleados.');
                } else {
                    if ($this->isCsrfTokenValid('delete'.$school->getId(), $request->request->get('_token'))) {
                        $schoolRepository->remove($school, true);
                    }
                }

                return $this->redirectToRoute('app_school_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }

    }
}
