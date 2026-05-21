<?php

namespace App\Controller;

use App\Entity\EmployeeTeacherDisciplinaryField;
use App\Form\EmployeeTeacherDisciplinaryFieldType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\EmployeeTeacherDisciplinaryFieldRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/employee/teacher/disciplinary/field")
 */
class EmployeeTeacherDisciplinaryFieldController extends AbstractController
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
     * @Route("/", name="app_employee_teacher_disciplinary_field_index", methods={"GET"})
     */
    public function index(EmployeeTeacherDisciplinaryFieldRepository $employeeTeacherDisciplinaryFieldRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Campos Disciplinarios", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_disciplinary_field/index.html.twig', [
                    'employee_teacher_disciplinary_fields' => $employeeTeacherDisciplinaryFieldRepository->findAll(),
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
     * @Route("/new", name="app_employee_teacher_disciplinary_field_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeTeacherDisciplinaryFieldRepository $employeeTeacherDisciplinaryFieldRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Campos Disciplinarios Agregar", $this->applicationsAvailable)) {
                $employeeTeacherDisciplinaryField = new EmployeeTeacherDisciplinaryField();
                $form = $this->createForm(EmployeeTeacherDisciplinaryFieldType::class, $employeeTeacherDisciplinaryField);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($employeeTeacherDisciplinaryFieldRepository->findOneBy(['Name' => $employeeTeacherDisciplinaryField->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar el elemento ' . $employeeTeacherDisciplinaryField->getName() . ' debido a que ya se ha registrado anteriormente el mismo nombre.');
                    } else {
                        $employeeTeacherDisciplinaryFieldRepository->add($employeeTeacherDisciplinaryField, true);
                        return $this->redirectToRoute('app_employee_teacher_disciplinary_field_index', [], Response::HTTP_SEE_OTHER);
                    }

                }

                return $this->renderForm('employee_teacher_disciplinary_field/new.html.twig', [
                    'employee_teacher_disciplinary_field' => $employeeTeacherDisciplinaryField,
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
     * @Route("/{id}", name="app_employee_teacher_disciplinary_field_show", methods={"GET"})
     */
    public function show(EmployeeTeacherDisciplinaryField $employeeTeacherDisciplinaryField): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Campos Disciplinarios Detalle", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_disciplinary_field/show.html.twig', [
                    'employee_teacher_disciplinary_field' => $employeeTeacherDisciplinaryField,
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
     * @Route("/{id}/edit", name="app_employee_teacher_disciplinary_field_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, EmployeeTeacherDisciplinaryField $employeeTeacherDisciplinaryField, EmployeeTeacherDisciplinaryFieldRepository $employeeTeacherDisciplinaryFieldRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Campos Disciplinarios Editar", $this->applicationsAvailable)) {
                $form = $this->createForm(EmployeeTeacherDisciplinaryFieldType::class, $employeeTeacherDisciplinaryField);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $employeeTeacherDisciplinaryFieldRepository->add($employeeTeacherDisciplinaryField, true);

                    return $this->redirectToRoute('app_employee_teacher_disciplinary_field_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('employee_teacher_disciplinary_field/edit.html.twig', [
                    'employee_teacher_disciplinary_field' => $employeeTeacherDisciplinaryField,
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
     * @Route("/{id}", name="app_employee_teacher_disciplinary_field_delete", methods={"POST"})
     */
    public function delete(Request $request, EmployeeTeacherDisciplinaryField $employeeTeacherDisciplinaryField, EmployeeTeacherDisciplinaryFieldRepository $employeeTeacherDisciplinaryFieldRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Campos Disciplinarios Eliminar", $this->applicationsAvailable)) {
                //if (!is_null($employeeTeacherDisciplinaryField) {
                    //$this->addFlash('flash_alert', 'No se puede eliminar la aplicación ' . $application->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                //} else {
                    if ($this->isCsrfTokenValid('delete'.$employeeTeacherDisciplinaryField->getId(), $request->request->get('_token'))) {
                        $employeeTeacherDisciplinaryFieldRepository->remove($employeeTeacherDisciplinaryField, true);
                    }
                //}
                return $this->redirectToRoute('app_employee_teacher_disciplinary_field_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }
}
