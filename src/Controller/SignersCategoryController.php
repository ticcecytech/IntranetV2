<?php

namespace App\Controller;

use App\Entity\SignersCategory;
use App\Form\SignersCategoryType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\SignersCategoryRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/signers/category")
 */
class SignersCategoryController extends AbstractController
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
     * @Route("/", name="app_signers_category_index", methods={"GET"})
     */
    public function index(SignersCategoryRepository $signersCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Categoría de Firma")) {
                return $this->render('signers_category/index.html.twig', [
                    'signers_categories' => $signersCategoryRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_signers_category_new", methods={"GET", "POST"})
     */
    public function new(Request $request, SignersCategoryRepository $signersCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Categoría de Firma Agregar")) {
                $signersCategory = new SignersCategory();
                $form = $this->createForm(SignersCategoryType::class, $signersCategory);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($signersCategoryRepository->findOneBy(['Name' => $signersCategory->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar la categoría de firma ' . $signersCategory->getName() . ' debido a que ya se ha registrado anteriormente.');
                    } else {
                        $signersCategoryRepository->add($signersCategory, true);
                        return $this->redirectToRoute('app_signers_category_index', [], Response::HTTP_SEE_OTHER);
                    }

                }

                return $this->renderForm('signers_category/new.html.twig', [
                    'signers_category' => $signersCategory,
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
     * @Route("/{id}", name="app_signers_category_show", methods={"GET"})
     */
    public function show(SignersCategory $signersCategory): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Categoría de Firma Detalle")) {
                return $this->render('signers_category/show.html.twig', [
                    'signers_category' => $signersCategory,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_signers_category_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, SignersCategory $signersCategory, SignersCategoryRepository $signersCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Categoría de Firma Editar")) {
                $form = $this->createForm(SignersCategoryType::class, $signersCategory);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $signersCategoryRepository->add($signersCategory, true);

                    return $this->redirectToRoute('app_signers_category_index', [], Response::HTTP_SEE_OTHER);
                }

                return $this->renderForm('signers_category/edit.html.twig', [
                    'signers_category' => $signersCategory,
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
     * @Route("/{id}", name="app_signers_category_delete", methods={"POST"})
     */
    public function delete(Request $request, SignersCategory $signersCategory, SignersCategoryRepository $signersCategoryRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Categoría de Firma Eliminar")) {
                /*if (!is_null($application->getModule()) || $application->getProfiles()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar la aplicación ' . $application->getName() . ' debido a que tiene una relación con una o varias Categoría de Firma.');
                } else {*/
                    if ($this->isCsrfTokenValid('delete'.$signersCategory->getId(), $request->request->get('_token'))) {
                        $signersCategoryRepository->remove($signersCategory, true);
                    }
                //}
                return $this->redirectToRoute('app_signers_category_index', [], Response::HTTP_SEE_OTHER);

            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }



    }
}
