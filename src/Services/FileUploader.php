<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;


class FileUploader
{
    private $userSignatureDirectory;
    private $employeePhotographDirectory;
    private $slugger;

    public function __construct($userSignatureDirectory, $employeePhotographDirectory, SluggerInterface $slugger)
    {
        $this->userSignatureDirectory = $userSignatureDirectory;
        $this->employeePhotographDirectory = $employeePhotographDirectory;
        $this->slugger = $slugger;
    }

    public function uploadUserSignature(UploadedFile $file)
    {
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $fileName = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

        try {
            $file->move($this->getUserSignatureDirectory(), $fileName);
        } catch (FileException $e) {
            return $e;
            // ... handle exception if something happens during file upload
        }

        return $fileName;
    }

    public function uploadEmployeePhotograph(UploadedFile $file)
    {
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $fileName = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

        try {
            $file->move($this->getEmployeePhotographDirectory(), $fileName);
        } catch (FileException $e) {
            return $e;
            // ... handle exception if something happens during file upload
        }

        return $fileName;
    }

    public function getUserSignatureDirectory()
    {
        return $this->userSignatureDirectory;
    }

    public function getEmployeePhotographDirectory()
    {
        return $this->employeePhotographDirectory;
    }
}
