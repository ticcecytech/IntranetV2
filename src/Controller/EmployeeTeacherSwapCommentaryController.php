<?php

namespace App\Controller;

use App\Entity\EmployeeTeacherSwap;
use App\Entity\EmployeeTeacherSwapCommentary;
use App\Form\EmployeeTeacherSwapCommentaryType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\EmployeeTeacherSwapCommentaryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/employee/teacher/swap/commentary")
 */
class EmployeeTeacherSwapCommentaryController extends AbstractController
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
     * @Route("/new", name="app_employee_teacher_swap_commentary_new", methods={"GET", "POST"})
     */
    public function new(Request $request, EmployeeTeacherSwapCommentaryRepository $employeeTeacherSwapCommentaryRepository)
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Permutas Docentes Agregar", $this->applicationsAvailable)) {
                $employeeTeacherSwapId = $request->request->get('employeeTeacherSwapId');
                $swapCommentary = $request->request->get('swapCommentary');
                $employeeTeacherSwapCommentary = new EmployeeTeacherSwapCommentary();
                $employeeTeacherSwapCommentary->setPostDate(new \DateTime("now", new \DateTimeZone("America/Chihuahua")));
                $employeeTeacherSwapCommentary->setContent($swapCommentary);
                $employeeTeacherSwapCommentary->setEmployeeTeacherSwap($this->entityManagerInterface->getRepository(EmployeeTeacherSwap::class)->findOneBy(['id' => $employeeTeacherSwapId]));
                $employeeTeacherSwapCommentary->setUser($this->getUser());
                $employeeTeacherSwapCommentaryRepository->add($employeeTeacherSwapCommentary, true);
                return new JsonResponse(array(
                    'result' => 'Ok'),
                    200);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }


    }

    /**
     * @Route("/{id}", name="app_employee_teacher_swap_commentary_show", methods={"GET"})
     */
    public function show(EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary): Response
    {
        return $this->render('employee_teacher_swap_commentary/show.html.twig', [
            'employee_teacher_swap_commentary' => $employeeTeacherSwapCommentary,
        ]);
    }

    /**
     * @Route("/{id}/edit", name="app_employee_teacher_swap_commentary_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary, EmployeeTeacherSwapCommentaryRepository $employeeTeacherSwapCommentaryRepository): Response
    {
        $form = $this->createForm(EmployeeTeacherSwapCommentaryType::class, $employeeTeacherSwapCommentary);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $employeeTeacherSwapCommentaryRepository->add($employeeTeacherSwapCommentary, true);

            return $this->redirectToRoute('app_employee_teacher_swap_commentary_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('employee_teacher_swap_commentary/edit.html.twig', [
            'employee_teacher_swap_commentary' => $employeeTeacherSwapCommentary,
            'form' => $form,
        ]);
    }

    /**
     * @Route("/{id}", name="app_employee_teacher_swap_commentary_delete", methods={"POST"})
     */
    public function delete(Request $request, EmployeeTeacherSwapCommentary $employeeTeacherSwapCommentary, EmployeeTeacherSwapCommentaryRepository $employeeTeacherSwapCommentaryRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$employeeTeacherSwapCommentary->getId(), $request->request->get('_token'))) {
            $employeeTeacherSwapCommentaryRepository->remove($employeeTeacherSwapCommentary, true);
        }

        return $this->redirectToRoute('app_employee_teacher_swap_commentary_index', [], Response::HTTP_SEE_OTHER);
    }
}
