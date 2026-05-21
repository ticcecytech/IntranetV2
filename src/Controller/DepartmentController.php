<?php

namespace App\Controller;

use App\Entity\Department;
use App\Form\DepartmentType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\DepartmentRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/department")
 */
class DepartmentController extends AbstractController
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
     * @Route("/", name="app_department_index", methods={"GET"})
     */
    public function index(DepartmentRepository $departmentRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Departamentos")) {
                return $this->render('department/index.html.twig', [
                    'departments' => $departmentRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_department_new", methods={"GET", "POST"})
     */
    public function new(Request $request, DepartmentRepository $departmentRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Departamentos Agregar")) {
                $department = new Department();
                $form = $this->createForm(DepartmentType::class, $department);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $departmentRepository->add($department, true);

                    return $this->redirectToRoute('app_department_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('department/new.html.twig', [
                    'department' => $department,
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
     * @Route("/{id}", name="app_department_show", methods={"GET"})
     */
    public function show(Department $department): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Departamentos Detalle")) {
                return $this->render('department/show.html.twig', [
                    'department' => $department,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_department_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Department $department, DepartmentRepository $departmentRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Departamentos Editar")) {
                $form = $this->createForm(DepartmentType::class, $department);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $departmentRepository->add($department, true);

                    return $this->redirectToRoute('app_department_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('department/edit.html.twig', [
                    'department' => $department,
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
     * @Route("/{id}", name="app_department_delete", methods={"POST"})
     */
    public function delete(Request $request, Department $department, DepartmentRepository $departmentRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Departamentos Eliminar")) {
                if ($department->getEmployees()->count() > 0) {
                    $this->addFlash('relation_exists', 'No se puede eliminar el departamento ' . $department->getName() . ' debido a que tiene una relación con uno varios empleados.');
                } else {
                    if ($this->isCsrfTokenValid('delete'.$department->getId(), $request->request->get('_token'))) {
                        $departmentRepository->remove($department, true);
                    }
                }
                return $this->redirectToRoute('app_department_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
