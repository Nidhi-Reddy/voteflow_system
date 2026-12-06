// CI/CD pipeline: Git -> Maven -> Docker -> Docker Hub -> Kubernetes
// Runs on a Windows Jenkins agent (hence `bat`). Requires the Jenkins credential
// "dockerhub-creds" (Username with password) to be configured.
pipeline {
    agent any

    environment {
        DOCKER_IMAGE = 'harika1305/voting:latest'
    }

    stages {
        stage('Clean Workspace') {
            steps {
                cleanWs()
            }
        }

        stage('Clone Repository') {
            steps {
                git branch: 'main',
                    url: 'https://github.com/UserHarika2/voteflow-online-voting-system.git'
            }
        }

        stage('Build & Run Tests') {
            steps {
                bat 'mvn clean test'
            }
            post {
                always {
                    junit 'target/surefire-reports/*.xml'
                }
            }
        }

        stage('Package Application') {
            steps {
                bat 'mvn package -DskipTests'
            }
        }

        stage('Build Docker Image') {
            steps {
                bat "docker build -t %DOCKER_IMAGE% ."
            }
        }

        stage('Push to Docker Hub') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'dockerhub-creds',
                    usernameVariable: 'DOCKER_USER',
                    passwordVariable: 'DOCKER_PASS'
                )]) {
                    bat """
                    docker login -u %DOCKER_USER% -p %DOCKER_PASS%
                    docker push %DOCKER_IMAGE%
                    """
                }
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                bat 'kubectl apply -f k8s/deployment.yaml'
            }
        }
    }

    post {
        success { echo 'CI/CD pipeline executed successfully!' }
        failure { echo 'Pipeline failed. Check the stage logs above.' }
    }
}
