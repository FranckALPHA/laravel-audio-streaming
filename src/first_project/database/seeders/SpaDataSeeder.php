<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpaDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::firstOrCreate([
            'email' => 'admin@soniccurator.com'
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
        ]);

        $playlists = [
            [
                'nom' => 'Daily Mix 1',
                'description' => 'The Weekend, Khalid, Post Malone and more',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB0U6DxZNj4lA6Ii_hON15dFr6EilctLPmufmH1_NBNxnh6w6Ns7GBJPbGnJZXTH_qFasyBj3mPumc1P0JHNnJuTC_D3MZ0p3jUiLu5Ggkd-3MUSYsn6SUETHF13YzTql0Mvoo0sgRAWFlT8K5S5vd0N_lzyUYJsbHJzU-KI6NyVaIYkDRlSsMtwVGnxAonVD-gQv-fgZpYQDrOgF0xkQ0LcQ33h8G271YY_qf4YUgx1LGZ7yd8IpD9S6ktaz_1aYC_9CciVK3E0I0',
                'theme_color' => 'primary',
                'est_publique' => true,
            ],
            [
                'nom' => 'Discover Weekly',
                'description' => 'Your weekly mixtape of fresh music. Enjoy!',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBTOBsQkRqZ9gztAWZOzOH8fO8TXASmcLO0unuQrCeT3e8OYS6G98AsbEhfHytOTRTt5Em1Bkldc75o3wlXktT0_okRzIX3J8od4PIhcjV78h3kzb2d3_HZFDg9YxGXiNBylSVDkTASXDR22j1SrsHweqRUhnv0wAYNqj4DjAkmc09TGKStEnpHMgajCyXcjG3Jz9hhq7Tlw38RMzJeF180obxar9lBvx3t-ebwQXeixvsuKcvW5AQXxjLHOcUwevTuRMG6ZGpRGKA',
                'theme_color' => 'tertiary',
                'est_publique' => true,
            ],
            [
                'nom' => 'Release Radar',
                'description' => 'Catch all the latest music from artists you follow.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB2rUxo4RMVLIFJb2W2teRvfDedG0tIdyIhuZ6qPOOFqYmUUULM_QhsBJ99cV8xdeVD291c2qvIApCS2by34ZPTk7rbrZipBVbSAakFm68Item67f9rygjtvFu-xFp39mNlafix0A5UzebKa9Cp19khCMgA1jC9cK6FV9wyp10u8Ik-Tob955Yh1ch09XinS30oqSO-KnQ6yQtRVCmgSTlN-KdVBjAN2XT63dOaYGA8z17NoDHu6FYO96WGOd87TjLY01b1VJKE-fU',
                'theme_color' => 'error',
                'est_publique' => true,
            ],
            [
                'nom' => 'Summer Hits',
                'description' => 'The hottest songs of the season for your roadtrip.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCHCd8qFYYcqyi63fWBwYSoL-NAZHOZJwdT_8rhcLnc7v5iN6GPzdk8qi2F__SU-E1M8nu7Zc5IIOT9bDb1LCZ373aUOAY9S0YYTgBIWwfcnGiZynaJD6MFDdxyhTgK0N0VarVyVPQUGgpEtXM4jTsYGqv7AZR2kiYwt-D1OyLgh-TOmjV8L_sOEmsGARPewoN0UdemOhryMneIKIyMCK8FVc9s33DlhlA7XTVganyAVfQQksl5VlRTKMLbcZyyrfKnz4977ywcHUU',
                'theme_color' => 'secondary',
                'est_publique' => true,
            ],
            [
                'nom' => 'Deep Focus',
                'description' => 'Keep your head down with these ambient textures.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBRJJHlhZreURIsRYLncwOzemwO1qkcXLzsU0MLFdBqioGwLNa5ZS3Hemg38vWTJzfTXEPOYGXn5SRIXUuLnK6SsGfcia5hNq_Cq65q94HOwQuKKo63lOsayt4JSmzgucq6aWu6P13QkauaoNId6Tz9gMySuuqQ30-o-K2Z5UKi_mTtpP00YiYvUEuOJ2LcZMkBJl5VXTZS0tYi_PtJLHdh_zkycDQkcj-SszVN2jAAuUdKztv30GclBd5659ZudhhelyZ5KSGRuEc',
                'theme_color' => 'primary-container',
                'est_publique' => true,
            ]
        ];

        foreach($playlists as $key => $pl) {
            \App\Models\Playlist::updateOrCreate(
                ['nom' => $pl['nom']], 
                array_merge($pl, ['user_id' => $user->id])
            );
        }

        $artists = [
            [
                'nom_artiste' => 'Rhythmic Soul',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC5u6jvE8vK_zIVyYpxouUmH7aNtdu3xUwVSSu577m4e5TkWmRj5yKIgXBcZMW0qquInqNhPIF_1u4P1ZYwjTyaA8KAeqzLNp_78iFVjqmctVWyCcaBqtjRolVy6zK7SIULVeB-qMQFHf-v2-RSgflV2tEFPWY1Qo6VJjIYMuWeDAq0VzgIWictP509XS4lXXE9TAvQz9-nPMBiHq8wjQc-ubSv0DS6Skc1YKSAlTGzZH7OhA-ODZMVUyldY_9nDkq4fgE6Wx0C66U'
            ],
            [
                'nom_artiste' => 'The Jazz Trio',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBmxoMa1xBdG6KfIsTUArLsx-hyZg_YeeCGrraGVQpZaLAAJztqHs4dyLOz3sbU3jFkPgpo3h3MQLW9MibdNgvCIMMJ1k3mzP3tdy86de7PNR0XOoi5dexEEZp4xECh1SR9l9nD7XKJCFm0eF2vAr4MMAbtHzQi10Z7kR3gIvvhyaDmkTxZSA1izGUOeWSmQry9hX9JPkbYuREMbhSQMQZS21SyO6dm2UDp0Ro8azRfMawS3edMM3XfadBHnh6PbllTjHz6KJ5jMLQ'
            ],
            [
                'nom_artiste' => 'Cyber Pop',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBU_L-e9EkCBjA8NwbqLUB-IaJ5ViQt-sOIu6b9dOazoZqUeFk-qdYSAdhjne-sExnlgIIB1Q-2yPyv5TVPsyN03-vztkW65KoJVodjXZwRgGAFkxEXVtj6kCKPoX-lZlvxh0aj86bDF6a5v1NNk96j_nm5C9bPLsxm2gWzOWLHqDGxp4IIoyIwdMA1sPLlzRiETbG6cizCgOrO_xN3ERmbALS38Iz585QwkFiZmnin08U99egPH46_kYmN8dMfduYeX74W5d-nrgU'
            ],
            [
                'nom_artiste' => 'Lush Vocals',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAuDS8Wwx65YXPcrDtl7dyeCUEc7Nq1cBBTp9G1lI--BsvcDflz7Zqkcd1cZWBcQac7nLCaogrtOo2kWrnaOKlg1Jl57wKoorSGymHAHTuXLLNo7q8L8Xw_up9UJjAG2cgq0cH-I-maz-hVkE2AS4pOBeRqslcGRnjjx1XMCkLc8yEJANYPBOI_rNb5xbnd4fozEQqz1ZYSWdulhPezKyGo-ukBw-AcRdegqykiqjcMOBvdfkQpARhefBFxYGF_i8JxU4118z7P9Jw'
            ],
            [
                'nom_artiste' => 'Analog Synth',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCG6x0du1KjhgGgMvmL_Osiq5Et8BW86a7dhv8zBhLbzo_9qaQ62AdMD7jq51vAJM5W-auw5wtrfzbNbJKPgy0Kn57rsClzQPfPDak6htj1tyEKpuPKbje_o5Qn5BUpWAwVr8nF15eMreok__9xJEYjkopZvmgAWfCIzomXQ4BhuCUkbu-Xk8cXJqGtx9UEaLd2TxPwRTW5lKWvJcVt3awYXCDTbhRv78uNiuUuHHPOdZUbcXoes00NpsxW492NbhYG0n6Knl8jRdg'
            ],
        ];

        foreach($artists as $art) {
            \App\Models\Artist::updateOrCreate(
                ['nom_artiste' => $art['nom_artiste']],
                $art
            );
        }
    }
}
