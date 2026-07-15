import React from "react"
import { useStaticQuery, graphql } from "gatsby"
import Img from "gatsby-image/withIEPolyfill"

/*
 * This component is built using `gatsby-image` to automatically serve optimized
 * images with lazy loading and reduced file sizes. The image is loaded using a
 * `useStaticQuery`, which allows us to load the image from directly within this
 * component, rather than having to pass the image data down from pages.
 *
 * For more information, see the docs:
 * - `gatsby-image`: https://gatsby.dev/gatsby-image
 * - `useStaticQuery`: https://www.gatsbyjs.org/docs/use-static-query/
 */

const MapImage = ({key, imageName, className, alt= 'featured project image'}) => {
    /*const data = useStaticQuery(graphql`
    query mapImages {
        allFile(filter: {relativePath: {}, relativeDirectory: {eq: "project_images_map"}}) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                  ...GatsbyImageSharpFluid_withWebp
                }
              }
            }
          }
        }
      }
  `)*/

    /*let data;

    fetch('/your-graphql-endpoint', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            query: `
      query {
        allFile(
          filter: { relativePath: {}, relativeDirectory: { eq: "project_images_map" } }
        ) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                }
              }
            }
          }
        }
      }
    `
        })
    })
        .then(response => response.json())
        .then(data => {
            // Process the retrieved data here
            console.log(data);
        })
        .catch(error => {
            // Handle any errors that occur during the request
            console.error(error);
        });*/

    let data; // Declare the data variable outside the function

    fetch('/your-graphql-endpoint', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            query: `
      query {
        allFile(
          filter: { relativePath: {}, relativeDirectory: { eq: "project_images_map" } }
        ) {
          edges {
            node {
              base
              childImageSharp {
                fluid {
                  aspectRatio
                  base64
                  src
                  srcSet
                }
              }
            }
          }
        }
      }
    `
        })
    })
        .then(response => response.json())
        .then(responseData => {
            // Assign the fetched data to the outer data variable
            data = responseData.data;
        })
        .catch(error => {
            // Handle any errors that occur during the request
            console.error(error);
        });

// You can access the value of data outside the fetch function
    console.log(data);

    return (
        <>
            {data.allFile.edges.map(({node}, idx) => (
                node.base === imageName &&
                <Img key={idx} fluid={node.childImageSharp.fluid} className={className} alt={alt}/>
            ) )}
        </>
    )
}

export default MapImage
