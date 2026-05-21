<?php

namespace App\Controller;

use App\Entity\JobPosition;
use App\Form\JobPositionType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\JobPositionRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @Route("/intranet/job/position")
 */
class JobPositionController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;
    private TranslatorInterface $translator;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile, TranslatorInterface $translator)
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->translator = $translator;
    }

    public function setPermissions ()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_job_position_index", methods={"GET"})
     */
    public function index(JobPositionRepository $jobPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Puestos")) {
                return $this->render('job_position/index.html.twig', [
                    'job_positions' => $jobPositionRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->trans($e->getMessage())]);
        }
    }

    /**
     * @Route("/new", name="app_job_position_new", methods={"GET", "POST"})
     */
    public function new(Request $request, JobPositionRepository $jobPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Puestos Agregar")) {
                $jobPosition = new JobPosition();
                $form = $this->createForm(JobPositionType::class, $jobPosition);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $jobPositionRepository->add($jobPosition, true);

                    return $this->redirectToRoute('app_job_position_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('job_position/new.html.twig', [
                    'job_position' => $jobPosition,
                    'form' => $form,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->trans($e->getMessage())]);
        }
    }

    /**
     * @Route("/{id}", name="app_job_position_show", methods={"GET"})
     */
    public function show(JobPosition $jobPosition): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Puestos Detalle")) {
                return $this->render('job_position/show.html.twig', [
                    'job_position' => $jobPosition,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->trans($e->getMessage())]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_job_position_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, JobPosition $jobPosition, JobPositionRepository $jobPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Puestos Editar")) {
                $form = $this->createForm(JobPositionType::class, $jobPosition);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $jobPositionRepository->add($jobPosition, true);

                    return $this->redirectToRoute('app_job_position_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('job_position/edit.html.twig', [
                    'job_position' => $jobPosition,
                    'form' => $form,
                ]);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->trans($e->getMessage())]);
        }
    }

    /**
     * @Route("/{id}", name="app_job_position_delete", methods={"POST"})
     */
    public function delete(Request $request, JobPosition $jobPosition, JobPositionRepository $jobPositionRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Puestos Eliminar")) {
                if ($jobPosition->getEmployees()->count() > 0) {
                    $this->addFlash('relation_exists', 'No se puede eliminar el puesto ' . $jobPosition->getName() . ' debido a que tiene una relación con uno varios empleados.');
                } else {
                    if ($this->isCsrfTokenValid('delete'.$jobPosition->getId(), $request->request->get('_token'))) {
                        $jobPositionRepository->remove($jobPosition, true);
                    }
                }
                return $this->redirectToRoute('app_job_position_index', [], Response::HTTP_SEE_OTHER);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $this->translator->trans($e->getMessage())]);
        }
    }
}
