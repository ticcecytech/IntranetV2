<?php

namespace App\Controller;

use App\Entity\Module;
use App\Form\ModuleType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ModuleRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/module")
 */
class ModuleController extends AbstractController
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
     * @Route("/", name="app_module_index", methods={"GET"})
     */
    public function index(ModuleRepository $moduleRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Módulos")) {
                return $this->render('module/index.html.twig', [
                    'modules' => $moduleRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_module_new", methods={"GET", "POST"})
     */
    public function new(Request $request, ModuleRepository $moduleRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Módulos Agregar")) {
                $module = new Module();
                $form = $this->createForm(ModuleType::class, $module);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $moduleRepository->add($module, true);

                    return $this->redirectToRoute('app_module_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('module/new.html.twig', [
                    'module' => $module,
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
     * @Route("/{id}", name="app_module_show", methods={"GET"})
     */
    public function show(Module $module): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Módulos Detalle")) {
                return $this->render('module/show.html.twig', [
                    'module' => $module,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_module_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, Module $module, ModuleRepository $moduleRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Módulos Editar")) {
                $form = $this->createForm(ModuleType::class, $module);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $moduleRepository->add($module, true);

                    return $this->redirectToRoute('app_module_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('module/edit.html.twig', [
                    'module' => $module,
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
     * @Route("/{id}", name="app_module_delete", methods={"POST"})
     */
    public function delete(Request $request, Module $module, ModuleRepository $moduleRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Módulos Eliminar")) {
                if ($module->getApplications()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar el módulo ' . $module->getName() . ' debido a que tiene una relación con una o varias aplicaciones.');
                } else {
                    if ($this->isCsrfTokenValid('delete'.$module->getId(), $request->request->get('_token'))) {
                        $moduleRepository->remove($module, true);
                    }
                }
                return $this->redirectToRoute('app_module_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }
}
