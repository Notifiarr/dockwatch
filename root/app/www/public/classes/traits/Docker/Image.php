<?php

/*
----------------------------------
 ------  Created: 042124   ------
 ------  Austin Best	   ------
----------------------------------
*/

trait Image
{
    public function removeImage($image)
    {
        $cmd = sprintf(DockerSock::REMOVE_IMAGE, $this->shell->prepare($image));
        return $this->shell->exec($cmd . ' 2>&1');
    }

    public function pullImage($image)
    {
        $cmd = sprintf(DockerSock::PULL_IMAGE, $this->shell->prepare($image));
        return $this->shell->exec($cmd . ' 2>&1');
    }

    public function pruneImage($keepLabel = '')
    {
        $filter = '';

        if ($keepLabel != '') {
            //-- NEVER PRUNE WITHOUT THE FILTER THE USER ASKED FOR
            if (!preg_match(PRUNE_KEEP_LABEL_PATTERN, $keepLabel)) {
                return 'Image prune skipped, invalid keep label';
            }

            $filter = ' --filter ' . escapeshellarg('label!=' . $keepLabel);
        }

        $cmd = sprintf(DockerSock::PRUNE_IMAGE, $filter);
        return $this->shell->exec($cmd . ' 2>&1');
    }

    public function getImageSizes()
    {
        $cmd = DockerSock::IMAGE_SIZES;
        return $this->shell->exec($cmd . ' 2>&1');
    }

    public function getImageByDigest($image)
    {
        $cmd = sprintf(DockerSock::DIGEST_IMAGE_ID, $this->shell->prepare($image));
        return $this->shell->exec($cmd . ' 2>&1');
    }

    public function getImageHash($image)
    {
        $cmd = sprintf(DockerSock::IMAGE_HASH, $this->shell->prepare($image));
        return $this->shell->exec($cmd . ' 2>&1');
    }
}
