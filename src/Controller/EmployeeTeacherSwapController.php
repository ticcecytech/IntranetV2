<?php

namespace App\Controller;

use App\Entity\EmployeeTeacherSwap;
use App\Entity\EmployeeTeacherSwapCommentary;
use App\Entity\School;
use App\Form\EmployeeTeacherSwapType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\EmployeeTeacherSwapRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/employee/teacher/swap")
 */
class EmployeeTeacherSwapController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;
    private $entityManagerInterface;
    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile, EntityManagerInterface $entityManagerInterface)
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->entityManagerInterface = $entityManagerInterface;
    }

    public function setPermissions ()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/", name="app_employee_teacher_swap_index", methods={"GET"})
     */
    public function index(EmployeeTeacherSwapRepository $employeeTeacherSwapRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_swap/index.html.twig', [
                    'employee_teacher_swaps' => $employeeTeacherSwapRepository->findAll(),
                    'schools' => $this->entityManagerInterface->getRepository(School::class)->findBy(['Active' => 1]),
                    'employee' => $this->getUser()->getEmployee() ? $this->getUser()->getEmployee() : null,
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
     * @Route("/new", name="app_employee_teacher_swap_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeTeacherSwapRepository $employeeTeacherSwapRepository)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes Agregar", $this->applicationsAvailable)) {
                $schoolId = $request->request->get('schoolId');
                $swapDesiredStartDate = $request->request->get('swapDesiredStartDate');
                $swapCommentary = $request->request->get('swapCommentary');
                $dtz = new \DateTimeZone("America/Chihuahua");
                $currentDateTime = new \DateTime("now", $dtz);
                $employeeTeacherSwap = new EmployeeTeacherSwap();
                $employeeTeacherSwap->setEmployee($this->getUser()->getEmployee());
                $employeeTeacherSwap->setStatus("Solicitado");
                $employeeTeacherSwap->setActive(1);
                $employeeTeacherSwap->setDesiredStartDate(new \DateTime($swapDesiredStartDate));
                $employeeTeacherSwap->setInvoiceNumber($currentDateTime->format('Y') . $currentDateTime->format('m') . $currentDateTime->format('d') . '-' . uniqid());
                //$employeeTeacherSwap->setInvoiceNumber($currentDateTime->format('Y') . $currentDateTime->format('m') . $currentDateTime->format('d') . '-' . uniqid() . microtime());
                $employeeTeacherSwap->setRequestDate($currentDateTime);
                $employeeTeacherSwap->setSchoolDestination($schoolId ? $this->entityManagerInterface->getRepository(School::class)->findOneBy(['id' => $schoolId]) : null);
                $employeeTeacherSwap->setSchoolOrigin($this->getUser()->getEmployee()->getSchool());
                $employeeTeacherSwapRepository->add($employeeTeacherSwap, true);
                if (!is_null($swapCommentary) && $swapCommentary !== '') {
                    $employeeTeacherSwapCommentary = new employeeTeacherSwapCommentary();
                    $employeeTeacherSwapCommentary->setContent($swapCommentary);
                    $employeeTeacherSwapCommentary->setPostDate($currentDateTime);
                    $employeeTeacherSwapCommentary->setEmployeeTeacherSwap($employeeTeacherSwap);
                    $employeeTeacherSwapCommentary->setUser($this->getUser());
                    $this->entityManagerInterface->getRepository(EmployeeTeacherSwapCommentary::class)->add($employeeTeacherSwapCommentary, true);
                }
                return new JsonResponse(array(
                    'result' => 'Ok',
                    'invoice_number' => $employeeTeacherSwap->getInvoiceNumber()),
                    200);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/{id}", name="app_employee_teacher_swap_show", methods={"GET"})
     */
    public function show(EmployeeTeacherSwap $employeeTeacherSwap): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes Detalle", $this->applicationsAvailable)) {
                return $this->render('employee_teacher_swap/show.html.twig', [
                    'employee_teacher_swap' => $employeeTeacherSwap,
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
     * @Route("/{id}/edit", name="app_employee_teacher_swap_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, EmployeeTeacherSwap $employeeTeacherSwap, EmployeeTeacherSwapRepository $employeeTeacherSwapRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes Editar", $this->applicationsAvailable)) {
                $form = $this->createForm(EmployeeTeacherSwapType::class, $employeeTeacherSwap);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $employeeTeacherSwapRepository->add($employeeTeacherSwap, true);

                    return $this->redirectToRoute('app_employee_teacher_swap_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('employee_teacher_swap/edit.html.twig', [
                    'employee_teacher_swap' => $employeeTeacherSwap,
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
     * @Route("/{id}", name="app_employee_teacher_swap_delete", methods={"POST"})
     */
    public function delete(Request $request, EmployeeTeacherSwap $employeeTeacherSwap, EmployeeTeacherSwapRepository $employeeTeacherSwapRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes Eliminar", $this->applicationsAvailable)) {
                if ($employeeTeacherSwap->getEmployeeTeacherSwapCommentaries()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar la permuta ' . $employeeTeacherSwap->getInvoiceNumber() . ' debido a que tiene uno o mas comentarios activos.');
                } else {
                if ($this->isCsrfTokenValid('delete'.$employeeTeacherSwap->getId(), $request->request->get('_token'))) {
                    $employeeTeacherSwapRepository->remove($employeeTeacherSwap, true);
                }
                }
                return $this->redirectToRoute('app_employee_teacher_swap_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }

    /**
     * @Route("/get/commentaries/{id}", name="app_employee_teacher_swap_get_commentaries", methods={"GET", "POST"})
     */
    public function getCommentaries($id)
    {
        return $this->render('employee_teacher_swap/commentaries.html.twig', [
            'commentaries' => $this->entityManagerInterface->getRepository(EmployeeTeacherSwap::class)->findOneBy(['id' => $id])->getEmployeeTeacherSwapCommentaries(),
        ]);
    }
}
