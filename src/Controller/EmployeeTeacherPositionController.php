<?php

namespace App\Controller;

use App\Entity\EmployeeTeacherPosition;
use App\Form\EmployeeTeacherPositionType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\EmployeeTeacherPositionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/employee/teacher/position")
 */
class EmployeeTeacherPositionController extends AbstractController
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
     * @Route("/", name="app_employee_teacher_position_index", methods={"GET"})
     */
    public function index(EmployeeTeacherPositionRepository $employeeTeacherPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Plazas Docentes", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_position/index.html.twig', [
                    'employee_teacher_positions' => $employeeTeacherPositionRepository->findAll(),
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
     * @Route("/new", name="app_employee_teacher_position_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeTeacherPositionRepository $employeeTeacherPositionRepository): Response
    {
        //try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Plazas Docentes Agregar", $this->applicationsAvailable)) {
                $employeeTeacherPosition = new EmployeeTeacherPosition();
                $form = $this->createForm(EmployeeTeacherPositionType::class, $employeeTeacherPosition);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($employeeTeacherPositionRepository->findOneBy(['Name' => $employeeTeacherPosition->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar el elemento ' . $employeeTeacherPosition->getName() . ' debido a que ya se ha registrado anteriormente el mismo nombre.');
                    } else {
                        $employeeTeacherPositionRepository->add($employeeTeacherPosition, true);
                        return $this->redirectToRoute('app_employee_teacher_position_index', [], Response::HTTP_SEE_OTHER);
                    }
                }

                return $this->renderForm('employee_teacher_position/new.html.twig', [
                    'employee_teacher_position' => $employeeTeacherPosition,
                    'form' => $form,
                    'currentUser' => $this->getUser(),
                    'apps' => $this->applicationsAvailable,
                    'allModules' => $this->modulesAvailable,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        /*} catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }*/

    }

    /**
     * @Route("/{id}", name="app_employee_teacher_position_show", methods={"GET"})
     */
    public function show(EmployeeTeacherPosition $employeeTeacherPosition): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Plazas Docentes Detalle", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_position/show.html.twig', [
                    'employee_teacher_position' => $employeeTeacherPosition,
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
     * @Route("/{id}/edit", name="app_employee_teacher_position_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, EmployeeTeacherPosition $employeeTeacherPosition, EmployeeTeacherPositionRepository $employeeTeacherPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Plazas Docentes Editar", $this->applicationsAvailable)) {
                $form = $this->createForm(EmployeeTeacherPositionType::class, $employeeTeacherPosition);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $employeeTeacherPositionRepository->add($employeeTeacherPosition, true);

                    return $this->redirectToRoute('app_employee_teacher_position_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('employee_teacher_position/edit.html.twig', [
                    'employee_teacher_position' => $employeeTeacherPosition,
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
     * @Route("/{id}", name="app_employee_teacher_position_delete", methods={"POST"})
     */
    public function delete(Request $request, EmployeeTeacherPosition $employeeTeacherPosition, EmployeeTeacherPositionRepository $employeeTeacherPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Plazas Docentes Eliminar", $this->applicationsAvailable)) {
                //if (!is_null($employeeTeacherDisciplinaryField) {
                //$this->addFlash('flash_alert', 'No se puede eliminar la aplicación ' . $application->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                //} else {
                if ($this->isCsrfTokenValid('delete'.$employeeTeacherPosition->getId(), $request->request->get('_token'))) {
                    $employeeTeacherPositionRepository->remove($employeeTeacherPosition, true);
                }
                //}
                return $this->redirectToRoute('app_employee_teacher_position_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }


    }
}
