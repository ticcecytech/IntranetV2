<?php

namespace App\Controller;

use App\Entity\Contracts;
use App\Entity\User;
use App\Form\ChangePasswordFormType;
use App\Form\UserSignatureType;
use App\Methods\GetApplicationsByProfileMethod;
use App\Security\EmailVerifier;
use App\Services\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class ChangePasswordController extends AbstractController
{
    private $applicationsByProfile;
    private $applicationsAvailable;
    private $modulesAvailable;
    private $fileUploader;
    private EmailVerifier $emailVerifier;

    public function __construct(EmailVerifier $emailVerifier, FileUploader $fileUploader, GetApplicationsByProfileMethod $applicationsByProfile)
    {
        $this->fileUploader = $fileUploader;
        $this->emailVerifier = $emailVerifier;
        $this->applicationsByProfile = $applicationsByProfile;
    }

    public function setPermissions()
    {
        $this->applicationsAvailable = $this->applicationsByProfile->getAllApplicationsActiveByProfiles($this->getUser()->getId());
        $this->modulesAvailable = $this->applicationsByProfile->getAllModulesAvailableForUser($this->applicationsAvailable);
    }

    /**
     * @Route("/change/password", name="app_change_password")
     */
    public function index(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, UserPasswordEncoderInterface $passwordEncoder): Response
    {
        try {
            $this->setPermissions();
            if ($this->applicationsByProfile->getApplicationPermission("Dashboard", $this->applicationsAvailable)) {
                $currentUser = $this->getUser();
                $user = new User();
                $form = $this->createForm(ChangePasswordFormType::class, $user);
                $form->handleRequest($request);
                $formSignature = $this->createForm(UserSignatureType::class, $user);
                $formSignature->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $oldPasswordRequest = $request->get('oldPassword');
                    $checkOldPasswordRequest = $passwordEncoder->isPasswordValid($currentUser, $oldPasswordRequest);

                    if ($checkOldPasswordRequest) {
                        // encode the plain password
                        $currentUser->setPassword(
                            $userPasswordHasher->hashPassword(
                                $user,
                                $form->get('plainPassword')->getData()
                            )
                        );

                        $entityManager->persist($currentUser);
                        $entityManager->flush();

                        // generate a signed url and email it to the user
                        $this->emailVerifier->sendEmailConfirmation('app_verify_email', $currentUser,
                            (new TemplatedEmail())
                                ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                                ->to($currentUser->getEmail())
                                ->subject('Confirmación de cambio de contraseña')
                                ->htmlTemplate('change_password/confirmation_email.html.twig')
                        );
                        // do anything else you need here, like send an email
                        $this->addFlash('change_password_success', 'Se ha cambiado su contraseña satisfacoriamente.');
                        //sleep(2);
                        //return $this->redirectToRoute('app_logout');
                    } else {
                        $this->addFlash('change_password_error', 'La antigua contraseña proporcionada no es valida.');
                    }

                } else if ($formSignature->isSubmitted() && $formSignature->isValid()) {
                    $userSiganutre = $formSignature->get('SignatureDocument')->getData();
                    if ($userSiganutre) {
                        $userSiganutreFileName = $this->fileUploader->uploadUserSignature($userSiganutre);
                        $currentUser->setSignatureDocument($userSiganutreFileName);
                    }
                    $entityManager->persist($currentUser);
                    $entityManager->flush();
                    $this->addFlash('change_password_success', 'Se ha cambiado su firma satisfacoriamente.');
                }
                return $this->render('change_password/index.html.twig', [
                    'currentEmployee' => $this->getUser()->getEmployee() ? $this->getUser()->getEmployee() : null,
                    'currentUser' => $this->getUser(),
                    'contracts' => $this->getDoctrine()->getRepository(Contracts::class)->findBy(['Employee' => $this->getUser()->getEmployee()]),
                    'changePasswordForm' => $form->createView(),
                    'userSignatureForm' => $formSignature->createView(),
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
     * @Route("/download/signeture/{documentName}", name="app_signature_download", methods={"GET", "POST"})
     */
    public function download_convocatory($documentName): BinaryFileResponse
    {
        $absolutePath = $this->getParameter('user_signatures') . '/' . $documentName;

        return new BinaryFileResponse($absolutePath);
    }
}
