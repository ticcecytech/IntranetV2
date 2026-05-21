<?php

namespace App\Controller;

use App\Entity\ContractCatalog;
use App\Form\ContractCatalogType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Repository\ContractCatalogRepository;
use App\Repository\PersonPropertiesCatalogRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/intranet/contract/catalog")
 */
class ContractCatalogController extends AbstractController
{
    private GetApplicationsByProfileMethod $applicationsByProfile;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions()
    {
        $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->applicationsByProfile->getAllModulesAvailableForUser();
    }

    /**
     * @Route("/", name="app_contract_catalog_index", methods={"GET"})
     */
    public function index(ContractCatalogRepository $contractCatalogRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Catálogo Contratos")) {
                return $this->render('contract_catalog/index.html.twig', [
                    'contract_catalogs' => $contractCatalogRepository->findAll(),
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/new", name="app_contract_catalog_new", methods={"GET", "POST"})
     */
    public function new(Request $request, ContractCatalogRepository $contractCatalogRepository, PersonPropertiesCatalogRepository $personPropertiesCatalogRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Catálogo Contratos Agregar")) {
                $contract = new ContractCatalog();
                $form = $this->createForm(ContractCatalogType::class, $contract);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    if (is_object($contractCatalogRepository->findOneBy(['Name' => $contract->getName()]))) {
                        $this->addFlash('flash_alert', 'No se puede agregar el contrato ' . $contract->getName() . ' debido a que ya se ha registrado anteriormente.');
                    } else {
                        $contractCatalogRepository->add($contract, true);
                        return $this->redirectToRoute('app_contract_catalog_index', [], Response::HTTP_SEE_OTHER);
                    }

                }

                return $this->renderForm('contract_catalog/new.html.twig', [
                    'contract_catalog' => $contract,
                    'contract_properties' => $personPropertiesCatalogRepository->findBy(['Active' => true]),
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
     * @Route("/{id}", name="app_contract_catalog_show", methods={"GET"})
     */
    public function show(ContractCatalog $contractCatalog): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Catálogo Contratos Detalle")) {
                return $this->render('contract_catalog/show.html.twig', [
                    'contract_catalog' => $contractCatalog,
                ]);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @Route("/{id}/edit", name="app_contract_catalog_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, ContractCatalog $contract, ContractCatalogRepository $contractCatalogRepository, PersonPropertiesCatalogRepository $personPropertiesCatalogRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Catálogo Contratos Editar")) {
                $form = $this->createForm(ContractCatalogType::class, $contract);
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $contractCatalogRepository->add($contract, true);
                    return $this->redirectToRoute('app_contract_catalog_index', [], Response::HTTP_SEE_OTHER);

                }

                return $this->renderForm('contract_catalog/edit.html.twig', [
                    'contract_catalog' => $contract,
                    'contract_properties' => $personPropertiesCatalogRepository->findBy(['Active' => true]),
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
     * @Route("/{id}", name="app_contract_catalog_delete", methods={"POST"})
     */
    public function delete(Request $request, ContractCatalog $contractCatalog, ContractCatalogRepository $contractRepository): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Catálogo Contratos Eliminar")) {
                if ($contractCatalog->getEmployees()->count() > 0 || $contractCatalog->getContracts()->count() > 0) {
                    $this->addFlash('flash_alert', 'No se puede eliminar el contrato ' . $contractCatalog->getName() . ' debido a que tiene una relación con una o varias personas.');
                } else {
                    if ($this->isCsrfTokenValid('delete' . $contractCatalog->getId(), $request->request->get('_token'))) {
                        $contractRepository->remove($contractCatalog, true);
                    }
                }
                return $this->redirectToRoute('app_contract_catalog_index', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e->getMessage()]);
        }
    }

}
