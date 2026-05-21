<?php

namespace App\Controller;

use App\Methods\GetApplicationsByProfileMethod;
use App\Services\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\File;

class CreateSignatureController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;
    private $fileUploader;
    private $entityManager;

    public function __construct(GetApplicationsByProfileMethod $applicationsByProfile, EntityManagerInterface $entityManager, FileUploader $fileUploader)
    {
        $this->applicationsByProfile = $applicationsByProfile;
        $this->entityManager = $entityManager;
        $this->fileUploader = $fileUploader;
    }

    public function setPermissions ()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/intranet/create/signature", name="app_create_signature")
     */
    public function index(): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Dashboard", $this->applicationsAvailable)) {
                return $this->render('create_signature/index.html.twig', [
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
     * @Route("/intranet/save/signature", name="app_save_signature", methods={"POST"})
     */
    public function save(Request $request): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Dashboard", $this->applicationsAvailable)) {
                $currentUser = $this->getUser();
                $siganatureBase64= $request->request->get('base64');
                $img = str_replace('data:image/png;base64,', '', $siganatureBase64);
                $fileData = base64_decode($img);
                $fileName = uniqid().'.png';
                file_put_contents($fileName, $fileData);
                $tmpFile = new File($fileName);
                $file = new UploadedFile($tmpFile->getPathname(), $tmpFile->getFilename(), $tmpFile->getMimeType(), 0, true);
                if ($file) {
                    $userSiganutreFileName = $this->fileUploader->uploadUserSignature($file);
                    $currentUser->setSignatureDocument($userSiganutreFileName);
                }
                $this->entityManager->persist($currentUser);
                $this->entityManager->flush();
                $this->addFlash('change_password_success', 'Se ha cambiado su firma satisfacoriamente.');
                return $this->redirectToRoute('app_change_password', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('exceptions/without_permission.html.twig', []);
            }
        } catch (\Exception $e) {
            return $this->render('exceptions/500.html.twig', ['error' => $e]);
        }
    }
}
