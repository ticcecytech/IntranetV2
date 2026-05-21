<?php

namespace App\Controller;

use App\Entity\EmployeeTeacherHourCategory;
use App\Form\EmployeeTeacherHourCategoryType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\EmployeeTeacherHourCategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/employee/teacher/hour/category")
 */
class EmployeeTeacherHourCategoryController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions ()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/", name="app_employee_teacher_hour_category_index", methods={"GET"})
     */
    public function index(EmployeeTeacherHourCategoryRepository $employeeTeacherHourCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Horas Docentes", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_hour_category/index.html.twig', [
                    'employee_teacher_hour_categories' => $employeeTeacherHourCategoryRepository->findAll(),
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/new", name="app_employee_teacher_hour_category_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeTeacherHourCategoryRepository $employeeTeacherHourCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Horas Docentes Agregar", $this->applicationsAvailable)) {
                $employeeTeacherHourCategory = new EmployeeTeacherHourCategory();
                $form = $this->createForm(EmployeeTeacherHourCategoryType::class, $employeeTeacherHourCategory);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($employeeTeacherHourCategoryRepository->findOneBy(['Name' => $employeeTeacherHourCategory->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar el elemento ' . $employeeTeacherHourCategory->getName() . ' debido a que ya se ha registrado anteriormente el mismo nombre.');
                    } else {
                        $employeeTeacherHourCategoryRepository->add($employeeTeacherHourCategory, true);
                        return $this->redirectToRoute('app_employee_teacher_hour_category_index', [], Response::HTTP_SEE_OTHER);
                    }

                }

                return $this->renderForm('employee_teacher_hour_category/new.html.twig', [
                    'employee_teacher_hour_category' => $employeeTeacherHourCategory,
                    'form' => $form,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}", name="app_employee_teacher_hour_category_show", methods={"GET"})
     */
    public function show(EmployeeTeacherHourCategory $employeeTeacherHourCategory): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Horas Docentes Detalle", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_hour_category/show.html.twig', [
                    'employee_teacher_hour_category' => $employeeTeacherHourCategory,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_employee_teacher_hour_category_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, EmployeeTeacherHourCategory $employeeTeacherHourCategory, EmployeeTeacherHourCategoryRepository $employeeTeacherHourCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Horas Docentes Editar", $this->applicationsAvailable)) {
                $form = $this->createForm(EmployeeTeacherHourCategoryType::class, $employeeTeacherHourCategory);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $employeeTeacherHourCategoryRepository->add($employeeTeacherHourCategory, true);

                    return $this->redirectToRoute('app_employee_teacher_hour_category_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('employee_teacher_hour_category/edit.html.twig', [
                    'employee_teacher_hour_category' => $employeeTeacherHourCategory,
                    'form' => $form,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}", name="app_employee_teacher_hour_category_delete", methods={"POST"})
     */
    public function delete(Request $request, EmployeeTeacherHourCategory $employeeTeacherHourCategory, EmployeeTeacherHourCategoryRepository $employeeTeacherHourCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Horas Docentes Eliminar", $this->applicationsAvailable)) {
                //if (!is_null($employeeTeacherDisciplinaryField) {
                //$this->addFlash('flash_alert', 'No se puede eliminar la aplicación ' . $application->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                //} else {
                if ($this->isCsrfTokenValid('delete'.$employeeTeacherHourCategory->getId(), $request->request->get('_token'))) {
                    $employeeTeacherHourCategoryRepository->remove($employeeTeacherHourCategory, true);
                }
                //}
                return $this->redirectToRoute('app_employee_teacher_hour_category_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }
}
