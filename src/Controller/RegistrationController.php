<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Repository\ProfileRepository;
use App\Repository\UserRepository;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class RegistrationController extends AbstractController
{
    private EmailVerifier $emailVerifier;
    private $profileRepository;

    public function __construct(EmailVerifier $emailVerifier, ProfileRepository $profileRepository)
    {
        $this->emailVerifier = $emailVerifier;
        $this->profileRepository = $profileRepository;
    }

    /**
     * @Route("/register", name="app_register")
     */
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //check if isEmployee and isAgree or check if isEmployee and isn´t Agree
            $inputEmail = $form->get('email')->getData();
            $isEmployee = $form->get('isEmployee')->getData();
            $isAgree = $form->get('isAgree')->getData();
            if ($isEmployee === 'Yes') {
                $user->setEmployee($entityManager->getRepository(Employee::class)->findOneBy(['InstitutionalEmail' => $inputEmail]));
            }
            // encode the plain password
            $user->addProfile($this->profileRepository->findOneBy(['Name' => 'Profesor']));
            $user->setPassword(
            $userPasswordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            $entityManager->persist($user);
            $entityManager->flush();

            // generate a signed url and email it to the user
            $this->emailVerifier->sendEmailConfirmation('app_verify_email', $user,
                (new TemplatedEmail())
                    ->from(new Address('intranet@cecytechihuahua.edu.mx', 'Intranet Cecytech'))
                    ->to($user->getEmail())
                    ->subject('Por favor confirma tu correo electrónico')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );
            // do anything else you need here, like send an email
            $this->addFlash('flash_success', 'Se ha enviado una liga a su correo electrónico para confirmar su identidad.');
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    /**
     * @Route("/verify/email", name="app_verify_email")
     */
    public function verifyUserEmail(Request $request, TranslatorInterface $translator, UserRepository $userRepository): Response
    {
        $id = $request->get('id');

        if (null === $id) {
            return $this->redirectToRoute('app_register');
        }

        //$user = $userRepository->find($id);
        $user = $userRepository->findOneBy(['id' => $id]);

        if (null === $user) {
            return $this->redirectToRoute('app_register');
        }

        // validate email confirmation link, sets User::isVerified=true and persists
        try {
            $this->emailVerifier->handleEmailConfirmation($request, $user);
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $translator->trans($exception->getReason(), [], 'VerifyEmailBundle'));

            return $this->redirectToRoute('app_register');
        }

        // @TODO Change the redirect on success and handle or remove the flash message in your templates
        $this->addFlash('flash_success', 'Tu correo electrónico ha sido verificado correctamente.');

        return $this->redirectToRoute('app_dashboard');
    }
}
